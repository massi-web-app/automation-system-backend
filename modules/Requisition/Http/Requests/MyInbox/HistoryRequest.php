<?php

namespace Modules\Requisition\Http\Requests\MyInbox;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class HistoryRequest extends FormRequest
{


    protected function prepareForValidation(): void
    {
        $this->merge([
            'state' => $this->input('state', 'open'),
        ]);
    }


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
                'string'
            ],

            'requester_code' => [
                'nullable',
                'integer',
            ],

            'template' => [
                'nullable',
                'integer',
            ],

            'department' => [
                'nullable',
                'integer',
            ],

            'action' => [
                'nullable',
                'integer'
            ],

            'requester' => [
                'nullable',
                'integer'
            ],

            'state' => [
                'required',
                Rule::in('open', 'close', 'all')
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
