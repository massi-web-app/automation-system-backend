<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class ProductBatchValidation implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        $productId = request()->input("items.{$index}.product_id");

        if (!$productId || !$value) {
            return;
        }

        $batchExists = DB::table('product_batches')
            ->where('id', $value)
            ->where('product_id', $productId)
            ->exists();

        if (!$batchExists) {
            $fail('این دسته متعلق به محصول انتخابی نیست');

        }
    }
}
