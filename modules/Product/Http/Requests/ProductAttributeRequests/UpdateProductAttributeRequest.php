<?php

namespace Modules\Product\Http\Requests\ProductAttributeRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductAttributeRequest extends FormRequest
{
    use BaseProductAttributeValidateRequest;
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required", Rule::unique('product_attributes', 'name')->ignore($this->productAttribute), "max:255"],
            "is_selectable" => ["required", "boolean"],
            "input_type_id" => ["required", "exists:input_types,id"],
            "product_category_id" => ["required", "exists:product_categories,id"],
            "is_required" => ["required", "boolean"],
            "description" => ["nullable", "string", "max:255"],
            "is_unique" => ["required", "boolean"],
            "is_general" => ["required", "boolean"],
            "is_visible" => ["sometimes", "boolean"],
            'select_options' => ['nullable', 'array'],
            'select_options.*' => ['required_with:select_options', 'exists:product_attribute_options,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $this->validateSelectOptions($validator);
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
