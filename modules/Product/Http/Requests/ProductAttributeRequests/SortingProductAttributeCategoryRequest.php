<?php

namespace Modules\Product\Http\Requests\ProductAttributeRequests;

use Illuminate\Foundation\Http\FormRequest;

class SortingProductAttributeCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "product_category_id" => ["required", "exists:product_categories,id"],
            "product_attribute_id" => ["required", "exists:product_attributes,id"],
            "new_position" => ["required", "numeric", "min:1"],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
