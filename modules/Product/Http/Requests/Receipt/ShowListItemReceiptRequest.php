<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;

class ShowListItemReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'product_batch_id' => ['required', 'exists:product_batches,id'],
            'serial_item_index' => ['nullable', 'exists:product_attribute_values,serial_item_index'],
        ];
    }

    public function attributes(): array
    {
         $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
