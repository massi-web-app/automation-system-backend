<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Validation\Rule;
use Modules\Product\Models\Receipt;
use Illuminate\Foundation\Http\FormRequest;

class ShowReceiptUserInboxRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [

            's' => [
                'nullable',
                'string'
            ],

            'type' => [
                'nullable',
                Rule::in([Receipt::RECIPIENT_TYPE_COLLEAGUE, Receipt::RECIPIENT_TYPE_DEPARTMENT])
            ],

            'status' => [
                'nullable',
                Rule::in([Receipt::STATUS_PENDING, Receipt::STATUS_SIGNED, Receipt::STATUS_CANCELLED,Receipt::STATUS_REJECT])
            ],

            'generate_type' => [
                'nullable',
                Rule::in(Receipt::RECIPIENT_GENERATION)
            ],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
