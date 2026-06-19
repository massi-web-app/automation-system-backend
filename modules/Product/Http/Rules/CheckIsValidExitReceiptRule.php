<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Collection;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;

class CheckIsValidExitReceiptRule implements ValidationRule
{
    private array $errors = [];
    private ?Collection $receiptItems = null;
    private array $availableQuantities = []; // کش موجودی محاسبه شده

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_array($value) || empty($value)) {
            $fail('لطفاً حداقل یک آیتم برای رسید خروجی انتخاب کنید.');
            return;
        }

        $itemIds = collect($value)->pluck('recipient_item_id')->filter()->unique()->toArray();

        $this->loadReceiptItems($itemIds);

        foreach ($value as $index => $item) {
            $this->validateItem($item, $index + 1);
        }

        if (!empty($this->errors)) {
            $fail(implode(' | ', $this->errors));
        }
    }

    /**
     * بارگذاری آیتم‌های رسید
     */
    private function loadReceiptItems(array $itemIds): void
    {
        $this->receiptItems = ReceiptItem::with('receipt:id,status,receipt_number,recipient_generation_type,recipient_type,recipient_id')
            ->whereIn('id', $itemIds)
            ->select([
                'id',
                'receipt_id',
                'product_id',
                'product_batch_id',
                'quantity',
                'serial_item_index',
                'active_quantity',
                'returned_at'
            ])
            ->get()
            ->keyBy('id');
    }

    private function validateItem(array $item, int $position): void
    {
        if (!$this->validateStructure($item, $position)) {
            return;
        }

        $itemId = $item['recipient_item_id'];
        $requestedQuantity = $item['quantity'];

        if (!$this->receiptItems->has($itemId)) {
            $this->errors[] = "ردیف {$position}: آیتم رسید با شناسه {$itemId} یافت نشد.";
            return;
        }

        $receiptItem = $this->receiptItems->get($itemId);

        $this->checkReceiptStatus($receiptItem, $position);
        $this->checkReturnStatus($receiptItem, $position);
        $this->checkSerialItem($receiptItem, $requestedQuantity, $position);

        $this->checkValidateQuantity($receiptItem, $requestedQuantity, $position);

//        $this->checkTotalAvailableQuantity($receiptItem, $requestedQuantity, $position);
    }

    private function validateStructure(array $item, int $position): bool
    {
        if (!isset($item['recipient_item_id']) || !isset($item['quantity'])) {
            $this->errors[] = "ردیف {$position}: ساختار داده نامعتبر است (شناسه و تعداد الزامی است).";
            return false;
        }

        if (!is_numeric($item['quantity']) || $item['quantity'] <= 0) {
            $this->errors[] = "ردیف {$position}: تعداد باید عددی مثبت باشد.";
            return false;
        }

        return true;
    }

    private function checkReceiptStatus(ReceiptItem $receiptItem, int $position): void
    {
        $allowedStatuses = [Receipt::STATUS_SIGNED, Receipt::STATUS_CANCELLED];

        if (!$receiptItem->receipt) {
            $this->errors[] = "ردیف {$position}: رسید مربوط به این آیتم یافت نشد.";
            return;
        }

        if (!in_array($receiptItem->receipt->status, $allowedStatuses)) {
            $receiptNumber = $receiptItem->receipt->receipt_number ?? 'بدون شماره';
            $currentStatus = Receipt::receiptStatusLabel($receiptItem->receipt->status);

            $this->errors[] = "ردیف {$position}: رسید شماره {$receiptNumber} در وضعیت «{$currentStatus}» است. " .
                "برای ثبت رسید خروجی، رسید باید در وضعیت «امضا شده» یا «تایید شده» باشد.";
        }
    }

    private function checkReturnStatus(ReceiptItem $receiptItem, int $position): void
    {
        if ($receiptItem->returned_at !== null) {
            $this->errors[] = "ردیف {$position}: این آیتم قبلاً برگشت داده شده است.";
        }
    }

    private function checkSerialItem(ReceiptItem $receiptItem, int $quantity, int $position): void
    {
        if ($receiptItem->serial_item_index !== null && $quantity > 1) {
            $this->errors[] = "ردیف {$position}: برای کالای سریالی فقط می‌توانید تعداد 1 را انتخاب کنید.";
        }
    }

    /**
     */
    private function checkTotalAvailableQuantity(ReceiptItem $receiptItem, int $requestedQuantity, int $position): void
    {
        $cacheKey = $this->generateCacheKey($receiptItem);

        if (!isset($this->availableQuantities[$cacheKey])) {
            $this->availableQuantities[$cacheKey] = $this->calculateAvailableQuantity($receiptItem);
        }

        $availableQuantity = $this->availableQuantities[$cacheKey];

        if ($requestedQuantity > $availableQuantity) {
            $this->errors[] = "ردیف {$position}: تعداد درخواستی ({$requestedQuantity}) " .
                "بیشتر از موجودی کل ({$availableQuantity}) است.";
        }

        $this->availableQuantities[$cacheKey] -= $requestedQuantity;
    }

    /**
     */
    private function calculateAvailableQuantity(ReceiptItem $receiptItem): int
    {
        $recipient = $receiptItem->receipt;


        $totalInput = $this->getTotalInputQuantity(
            $receiptItem->product_id,
            $receiptItem->product_batch_id,
            $receiptItem->serial_item_index,
            $recipient->recipient_type,
            $recipient->recipient_id
        );


        $totalOutput = $this->getTotalOutputQuantity(
            $receiptItem->product_id,
            $receiptItem->product_batch_id,
            $receiptItem->serial_item_index,
            $recipient->recipient_type,
            $recipient->recipient_id
        );

        $available = $totalInput - $totalOutput;

        return max(0, $available);
    }

    /**
     */
    private function getTotalInputQuantity($productId, $productBatchId, $serialItemIndex, $recipientType, $recipientId): int
    {
        $query = ReceiptItem::query()
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->where('receipt_items.product_id', $productId)
            ->where('receipt_items.product_batch_id', $productBatchId)
            ->where('receipts.recipient_type', $recipientType)
            ->where('receipts.recipient_id', $recipientId)
            ->where('receipts.recipient_generation_type', 'generate_receipt')
            ->where('receipts.status', Receipt::STATUS_SIGNED)
            ->whereNull('receipt_items.returned_at');

        if (is_null($serialItemIndex)) {
            $query->whereNull('receipt_items.serial_item_index');
        } else {
            $query->where('receipt_items.serial_item_index', $serialItemIndex);
        }

        return (int)$query->sum('receipt_items.quantity');
    }

    /**
     */
    private function getTotalOutputQuantity($productId, $productBatchId, $serialItemIndex, $recipientType, $recipientId): int
    {
        $query = ReceiptItem::query()
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->where('receipt_items.product_id', $productId)
            ->where('receipt_items.product_batch_id', $productBatchId)
            ->where('receipts.recipient_type', $recipientType)
            ->where('receipts.recipient_id', $recipientId)
            ->where('receipts.recipient_generation_type', 'exit_receipt')
            ->whereIn('receipts.status', [Receipt::STATUS_SIGNED, Receipt::STATUS_PENDING])
            ->whereNull('receipt_items.returned_at');

        if (is_null($serialItemIndex)) {
            $query->whereNull('receipt_items.serial_item_index');
        } else {
            $query->where('receipt_items.serial_item_index', $serialItemIndex);
        }

        return (int)$query->sum('receipt_items.quantity');
    }

    private function generateCacheKey(ReceiptItem $receiptItem): string
    {
        $serial = is_null($receiptItem->serial_item_index) ? 'NULL' : $receiptItem->serial_item_index;
        $batchId = is_null($receiptItem->product_batch_id) ? 'NULL' : $receiptItem->product_batch_id;

        return implode('_', [
            $receiptItem->product_id,
            $batchId,
            $serial,
            $receiptItem->receipt->recipient_type,
            $receiptItem->receipt->recipient_id
        ]);
    }

    private function checkValidateQuantity($receiptItem, mixed $requestedQuantity, int $position): void
    {
        if (!is_null($receiptItem->active_quantity)) {
            if ($receiptItem->active_quantity < $requestedQuantity) {
                $this->errors[] = "این مقدار وارد شده معتبر نیست لطفا مقدار معتبری را وارد کنید";
            }
        }
        if ($receiptItem->quantity < $requestedQuantity) {
            $this->errors[] = 'مقدار وارد شده معتبر نیست';
        }
    }

}
