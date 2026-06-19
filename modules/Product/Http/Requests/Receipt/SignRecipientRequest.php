<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\Http\Rules\CheckCancelledRecipientRule;
use Modules\Product\Http\Rules\CheckSignatureRule;
use Modules\Product\Http\Rules\CheckStatusRecipientRule;
use Modules\Product\Http\Rules\CheckValidRecipientForUserRule;
use Modules\Product\Models\Receipt;

class SignRecipientRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "status" => [
                'required',
                Rule::in([Receipt::STATUS_CANCELLED, Receipt::STATUS_SIGNED,Receipt::STATUS_REJECT]),
                new CheckCancelledRecipientRule($this->receipt)
            ],
            "signature" => [
                "required_if:status," . Receipt::STATUS_SIGNED,
                new CheckSignatureRule(),
                new CheckStatusRecipientRule($this->receipt, Receipt::STATUS_PENDING),
                new CheckValidRecipientForUserRule($this->receipt)
            ],
        ];
    }

    public function attributes(): array
    {
         $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
