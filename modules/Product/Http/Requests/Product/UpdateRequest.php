<?php

namespace Modules\Product\Http\Requests\Product;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'title' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('products')->ignore($this->route('product'))
            ],

            'min_stock_alert' => [
                'sometimes',
                'integer',
                'min:1'
            ],

        ];
    }

    public function attributes()
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
