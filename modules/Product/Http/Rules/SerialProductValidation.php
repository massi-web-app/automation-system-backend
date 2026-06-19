<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;

class SerialProductValidation implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        $productId = request()->input("items.{$index}.product_id");

        if (!$productId) {
            return;
        }

        $isSerialProduct = $this->checkIfProductIsSerial($productId);

        if ($isSerialProduct && $value === null) {
            $fail('برای محصولات سریالی، مشخصه سریال الزامی است');
        }

        if (!$isSerialProduct && $value !== null) {
            $fail('این محصول سریالی نیست');
        }

        if ($isSerialProduct && $value !== null && $this->serialAlreadyExists($productId, $value)) {
            $fail('این شماره سریال قبلاً در رسید دیگری ثبت شده است');
        }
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

    private function serialAlreadyExists(int $productId, int $serialIndex): bool
    {
        return DB::table('receipt_items')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('receipt_items.product_id', $productId)
            ->where('receipt_items.serial_item_index', $serialIndex)
            ->whereIn('receipts.status', ['draft', 'pending', 'signed'])
            ->exists();
    }

}
