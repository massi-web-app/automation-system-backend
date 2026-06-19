<?php

namespace Modules\Product\Http\Requests\ProductUnitRequests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "unique:units,name," . $this->unit->id],
            "symbol" => ["required", "unique:units,symbol," . $this->unit->id],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
