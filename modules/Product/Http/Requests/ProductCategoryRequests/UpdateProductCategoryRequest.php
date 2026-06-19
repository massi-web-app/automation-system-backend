<?php

namespace Modules\Product\Http\Requests\ProductCategoryRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductCategoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "title" => [
                'required',
                'string',
                Rule::unique('product_categories', 'id')->ignore($this->productCategory->id)
            ],
            "parent_id" => "nullable|exists:product_categories,id",
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
