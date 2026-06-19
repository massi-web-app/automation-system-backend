<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\Models\Receipt;

class ShowItemReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "type" => [
                "required",
                Rule::in([Receipt::RECIPIENT_TYPE_DEPARTMENT, Receipt::RECIPIENT_TYPE_COLLEAGUE])
            ],
            "recipient_id" => [
                'required',
                Rule::when(
                    $this->type === Receipt::RECIPIENT_TYPE_COLLEAGUE,
                    ['exists:colleagues,id'],
                    ['exists:departments,id']
                )
            ],
            "type_generation" => [
                "nullable",
                Rule::in(Receipt::RECIPIENT_GENERATION)
            ]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
