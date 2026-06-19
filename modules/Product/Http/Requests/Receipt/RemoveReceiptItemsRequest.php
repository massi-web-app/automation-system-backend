<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Product\Http\Rules\CheckQuantityProductRule;

class RemoveReceiptItemsRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'receipt_items_ids' => ['required', 'array'],
            "receipt_items_ids.*" => ['exists:receipt_items,id'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
