<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;
use Modules\Product\Models\Receipt;

class SerialIndexRequiredRule implements ValidationRule
{

    private ?int $productId;
    private ?int $productBatchId;
    private string $errorMessage = '';
    private array $requestData;

    public function __construct(array $requestData, protected string $key = 'items', protected string $recipientGenerationType = Receipt::RECIPIENT_GENERATE_TYPE)
    {
        $this->requestData = $requestData;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = $this->extractIndex($attribute);


        $this->productId = $this->requestData[$this->key][$index]['product_id'] ?? null;
        $this->productBatchId = $this->requestData[$this->key][$index]['product_batch_id'] ?? null;

        if (!$this->productId || !$this->productBatchId) {
            $fail("لطفا محصول را انتخاب کنید");
            return;
        }

        $isSerialProduct = $this->checkIfProductIsSerial($this->productId);
        $product = Product::find($this->productId);
        $productName = $product ? $product->title : "محصول شماره {$this->productId}";
        if ($isSerialProduct) {


            if (is_array($value) && !array_key_exists('serial_item_index', $value)) {
                $fail("محصول '{$productName}' دارای ویژگی سریالی است و قسمت مشخصه محصول  برای آن الزامی می‌باشد.");
                return;
            }


            if ($this->recipientGenerationType === Receipt::RECIPIENT_GENERATE_TYPE) {
                if (!$this->checkSerialUniqueness($this->productId, $value['serial_item_index'])) {
                    $fail($this->errorMessage);
                    return;
                }
            }


            if (!$this->checkQuantity($this->requestData)) {
                $fail($this->errorMessage);
                return;
            }

            if (!$this->checkNoDuplicateInRequest($index, $this->productId, $value['serial_item_index'])) {
                $fail($this->errorMessage);
                return;
            }


            if (!$this->checkSerialItemIndexIsValid($this->productId, $value['serial_item_index'], $value['product_batch_id'])) {
                $fail($this->errorMessage);
            }


        }


    }


    private function extractIndex(string $attribute): int
    {
        $parts = explode('.', $attribute);
        return (int)($parts[1] ?? 0);
    }

    private function checkIfProductIsSerial(int $productId): bool
    {
        $product = Product::find($productId);

        if (!$product) {
            return false;
        }

        return DB::table('product_attributes')
            ->join('product_category_attribute', 'product_attributes.id', '=', 'product_category_attribute.product_attribute_id')
            ->where('product_category_attribute.product_category_id', $product->product_category_id)
            ->where('product_attributes.is_general', false)
            ->exists();
    }

    private function checkSerialUniqueness(int $productId, $serialIndex): bool
    {
        $existingReceipt = DB::table('receipt_items')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('receipt_items.product_id', $productId)
            ->where('receipt_items.serial_item_index', $serialIndex)
            ->whereNull('receipt_items.returned_at')
            ->whereIn('receipts.status', [
                Receipt::STATUS_DRAFT,
                Receipt::STATUS_PENDING,
                Receipt::STATUS_SIGNED
            ])
            ->where('receipts.recipient_generation_type', Receipt::RECIPIENT_GENERATE_TYPE)
            ->select('receipts.receipt_number', 'receipts.status')
            ->orderByDesc('receipts.id')
            ->first();



        if ($existingReceipt) {
            $statusLabel = $this->getStatusLabel($existingReceipt->status);
            $this->errorMessage = "شماره سریال {$serialIndex} قبلاً در رسید شماره {$existingReceipt->receipt_number} با وضعیت {$statusLabel} ثبت شده است.";
            return false;
        }

        return true;
    }

    public function message(): string
    {
        return $this->errorMessage;
    }


    private function checkNoDuplicateInRequest(int $currentIndex, int $productId, $serialIndex): bool
    {
        $items = $this->requestData['items'] ?? [];


        foreach ($items as $index => $item) {
            if ($index === $currentIndex) {
                continue;
            }

            if (isset($item['product_id']) &&
                isset($item['serial_item_index']) &&
                $item['product_id'] == $productId &&
                $item['serial_item_index'] == $serialIndex) {

                $this->errorMessage = "محصول با شماره سریال {$serialIndex} قبلاً در این لیست اضافه شده است.";
                return false;
            }
        }

        return true;
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            Receipt::STATUS_DRAFT => 'پیش‌نویس',
            Receipt::STATUS_PENDING => 'در انتظار تایید',
            Receipt::STATUS_SIGNED => 'امضا شده',
            Receipt::STATUS_CANCELLED => 'لغو شده',
            default => $status
        };
    }

    private function checkSerialItemIndexIsValid(int $productId, int $serial_item_index, int $product_batch_id): bool
    {

        $check = DB::table('product_attribute_values')
            ->where('product_id', $productId)
            ->where('serial_item_index', $serial_item_index)
            ->where('product_batch_id', $product_batch_id)
            ->exists();


        if (!$check) {
            $this->errorMessage = "شماره اندیس وارد شده برای محصول نامعتبر است.";
        }

        return $check;
    }

    private function checkIsValidForCreateReceiptExit(mixed $productId, mixed $productBatchId, mixed $serial_item_index): bool
    {
        $checkIsValidGenerateReceiptExit = DB::table('receipt_items')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('product_id', $productId)
            ->where('serial_item_index', $serial_item_index)
            ->where('product_batch_id', $productBatchId)
            ->whereNotNull('returned_at')
            ->where('receipts.status', Receipt::STATUS_SIGNED)
            ->exists();


        if (!$checkIsValidGenerateReceiptExit) {
            $this->errorMessage = 'شما مجاز به ثبت رسید خروجی نیستید';
            return false;
        }

        return true;
    }

    private function checkQuantity(array $requestData)
    {

        $items = $this->requestData['items'] ?? [];


        foreach ($items as $index => $item) {
            if ($item['quantity'] > 1) {
                $this->errorMessage = 'مقدار وارد شده برای آیتم سریالی معتبر نیست';
                return false;
            }
        }
        return true;
    }


}
