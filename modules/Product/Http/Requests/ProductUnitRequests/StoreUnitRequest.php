<?php

namespace Modules\Product\Http\Requests\ProductUnitRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "unique:units,name"],
            "symbol" => ["required", "unique:units,symbol"],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
