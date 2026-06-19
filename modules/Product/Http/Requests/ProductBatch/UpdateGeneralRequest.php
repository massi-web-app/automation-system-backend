<?php

namespace Modules\Product\Http\Requests\ProductBatch;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralRequest extends FormRequest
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
                'integer',
                Rule::exists('product_attribute_values')
                    ->where('product_batch_id', $this->input('product_batch_id'))
            ],

            'product_batch_id' => [
                'required',
                'integer',
            ],

            'attributes' => [
                'required',
                'array',
            ],


        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
