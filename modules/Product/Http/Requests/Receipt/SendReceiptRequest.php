<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\Http\Rules\CheckItemReceiptRule;
use Modules\Product\Models\Receipt;

class SendReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Receipt::STATUES), new CheckItemReceiptRule($this->receipt)]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
