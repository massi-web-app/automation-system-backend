<?php

namespace Modules\Product\Http\Requests\ProductCategoryRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductCategoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "title" => 'required|string|unique:product_categories,title',
            "image" => "nullable|image:jpeg,jpg,png|max:2048",
            "parent_id" => "nullable|exists:product_categories,id",
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
