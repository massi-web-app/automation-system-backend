<?php

namespace Modules\Requisition\Http\Requests\MyRequisition;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Requisition\Enums\RequisitionStatusEnum;

class FilterRequest extends FormRequest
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

            'template' => [
                'nullable',
                'integer',
            ],

            'status' => [
                'nullable',
                Rule::enum(RequisitionStatusEnum::class),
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
