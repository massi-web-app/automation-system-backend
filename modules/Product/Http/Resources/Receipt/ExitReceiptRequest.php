<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Product\Http\Rules\CheckIsValidExitReceiptRule;

class ExitReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'recipient_items' => ['required', 'array', new CheckIsValidExitReceiptRule()],
            'recipient_items.*.description' => ['nullable', 'string'],
        ];
    }
}
