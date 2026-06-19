<?php

namespace Modules\Product\Http\Requests\ProductBatch;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [

            'product_id' => [
                'required',
                'integer'
            ],

            'product_batch_id' => [
                'required',
                'integer'
            ],

            'serial_item_index' => [
                'required',
                'integer',


                Rule::exists('product_attribute_values')
                    ->where('product_id', $this->input('product_id'))
                    ->where('product_batch_id', $this->input('product_batch_id'))
            ],

            'attributes' => [
                'required',
                'array',
            ],

            'attributes.*' => [
                'required',
                'array',
                "size:1"
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages(): array
    {
        return [
            "serial_item_index.exists" => trans('products::validation.serial_item_index_exits')
        ];
    }
}
