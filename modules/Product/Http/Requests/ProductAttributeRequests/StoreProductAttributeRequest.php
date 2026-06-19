<?php

namespace Modules\Product\Http\Requests\ProductAttributeRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductAttributeRequest extends FormRequest
{
    use BaseProductAttributeValidateRequest;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            "name" => ["required", "unique:product_attributes,name", "max:255"],
            "is_selectable" => ["required", "boolean"],
            "input_type_id" => ["required", "exists:input_types,id"],
            "product_category_id" => ["required", "exists:product_categories,id"],
            "is_required" => ["required", "boolean"],
            "is_unique" => ["required", "boolean"],
            "is_general" => ["required", "boolean"],
            "description" => ["nullable", "string", "max:255"],
            "is_visible" => ["sometimes", "boolean"],
        ];

        // بررسی مقدار is_selectable
        if ($this->input('is_selectable') === true) {
            $rules['select_options'] = ['required', 'array', 'min:1'];
            $rules['select_options.*'] = ['required', 'exists:product_attribute_options,id'];
        } elseif ($this->has('select_options')) {
            // اگر is_selectable false است اما select_options ارسال شده
            $rules['select_options'] = ['prohibited'];
        }

        return $rules;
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
