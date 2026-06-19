<?php

namespace Modules\Requisition\Http\Requests\MyInbox;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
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
                'string',
                'max:255'
            ],

            'request_number' => [
                'nullable',
                'string',
                'max:255'
            ],

            'requester_name' => [
                'nullable',
                'string',
            ],

            'requester_code' => [
                'nullable',
                'integer',
            ],

            'template' => [
                'nullable',
                'integer',
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}