<?php

namespace Modules\Product\Http\Requests\ProductBatch;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AddItemRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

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
}
