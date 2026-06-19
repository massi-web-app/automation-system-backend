<?php

namespace Modules\Product\Http\Requests\ProductAttributeOptionRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductAttributeOptionRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "name" => ["required", "array"],
            "name.*" => ["required", "string", "max:255", "unique:product_attribute_options,name"],
        ];
    }

    public function attributes()
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
