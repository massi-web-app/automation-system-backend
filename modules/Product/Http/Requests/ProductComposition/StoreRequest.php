<?php

namespace Modules\Product\Http\Requests\ProductComposition;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'parent_product_id' => [
                'required',
                Rule::exists('products', 'id')
            ],
            'parent_product_batch_id' => [
                'required',
                'exists:product_batches,id'
            ],
            'child_product_id' => [
                'required',
                'different:parent_product_id',
                Rule::exists('products', 'id')
            ],
            'child_product_batch_id' => [
                'required',
                'exists:product_batches,id'
            ],
            'parent_index_id' => [
                'required'
            ],
            'child_index_id' => [
                'required'
            ],

            'date_in' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
