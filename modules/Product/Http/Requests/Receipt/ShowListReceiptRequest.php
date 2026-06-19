<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\Models\Receipt;

class ShowListReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(Receipt::STATUES)],
            'generate_type' => ['sometimes', Rule::in(Receipt::RECIPIENT_GENERATION)],
            'receipt_number' => ['sometimes', 'string'],

            'created_at' => ['sometimes', 'array', 'min:1', 'max:2'],
            'created_at.start' => [
                'sometimes',
                'date_format:Y-m-d',
                'before_or_equal:created_at.end',
                'required_without:created_at.end'
            ],
            'created_at.end' => [
                'sometimes',
                'date_format:Y-m-d',
                'after_or_equal:created_at.start',
                'required_without:created_at.start',
            ],

            'recipient' => ['sometimes', 'array', 'min:1', 'max:2'],
            'recipient.type' => ['required_with:recipient', Rule::in([Receipt::RECIPIENT_TYPE_COLLEAGUE, Receipt::RECIPIENT_TYPE_DEPARTMENT])],
            'recipient.id' => ['sometimes', 'integer'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
