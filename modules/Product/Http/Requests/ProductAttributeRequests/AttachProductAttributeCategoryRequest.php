<?php

namespace Modules\Product\Http\Requests\ProductAttributeRequests;

use Illuminate\Foundation\Http\FormRequest;

class AttachProductAttributeCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "product_category_ids" => ["required", "array", "min:1"],
            "product_category_ids.*" => ["required", "exists:product_categories,id"],
            "product_attribute_ids" => ["required", "array", "min:1"],
            "product_attribute_ids.*.id" => ["required", "exists:product_attributes,id"],
            "product_attribute_ids.*.is_required" => ["required", "boolean"],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
