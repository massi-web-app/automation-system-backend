<?php

namespace Modules\Product\Http\Requests\ProductCategoryRequests;

use Illuminate\Foundation\Http\FormRequest;

class ListRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "title" => [
                'nullable',
                'string'
            ],
            "limit" => [
                'nullable',
                'integer'
            ],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
