<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;

class CheckQuantityProductRule implements ValidationRule
{
    private const MAX_SERIAL_QUANTITY = 1;

    public function __construct(
        protected readonly ReceiptItem $receiptItem
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Early return pattern for validation checks
        if ($this->validateReceiptEditability($fail)) {
            return;
        }

        if ($this->validateSerialItemQuantity($value, $fail)) {
            return;
        }

        $this->validateProductAvailability($value, $fail);
    }

    /**
     * Check if receipt can be edited based on its status
     */
    private function validateReceiptEditability(Closure $fail): bool
    {
        if (!$this->receiptItem->receipt->canBeEdited()) {
            $statusLabel = Receipt::receiptStatusLabel($this->receiptItem->receipt->status);
            $fail("رسید مورد نظر در وضعیت {$statusLabel} است، بنابراین نمی‌توانید آن را ویرایش کنید.");
            return true;
        }

        return false;
    }

    /**
     * Validate quantity for serial items
     */
    private function validateSerialItemQuantity(mixed $value, Closure $fail): bool
    {
        if ($this->isSerialItem() && $value > self::MAX_SERIAL_QUANTITY) {
            $fail("شما برای محصولات سریالی نمیتوانید مقدار بیشتر از یکی در نظر بگیرید.");
            return true;
        }

        return false;
    }

    /**
     * Check product availability in stock
     */
    private function validateProductAvailability(mixed $value, Closure $fail): void
    {
        $availableQuantity = $this->calculateAvailableQuantity();

        if ($availableQuantity < $value) {
            $fail('کمبود موجودی کالا لطفا کالا مورد نظر را افزایش موجودی دهید.');
        }
    }

    /**
     * Calculate available quantity for the product
     */
    private function calculateAvailableQuantity(): int
    {
        $product = $this->receiptItem->product;
        $reservedQuantity = $this->getReservedQuantity();

        // Exclude current item's quantity from reserved to allow editing
        $currentItemQuantity = $this->receiptItem->quantity ?? 0;

        return $product->total_quantity - $reservedQuantity + $currentItemQuantity;
    }

    /**
     * Get total reserved quantity for the product across all receipts
     */
    private function getReservedQuantity(): int
    {
        return ReceiptItem::query()
            ->where('product_id', $this->receiptItem->product_id)
            ->sum('quantity');
    }

    /**
     * Check if item is a serial item
     */
    private function isSerialItem(): bool
    {
        return !empty($this->receiptItem->serial_item_index);
    }
}
