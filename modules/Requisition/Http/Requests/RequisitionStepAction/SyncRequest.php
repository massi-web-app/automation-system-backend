<?php

namespace Modules\Requisition\Http\Requests\RequisitionStepAction;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SyncRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'requisition_step_id' => [
                'required',
                Rule::exists('requisition_template_steps')
                    ->where('requisition_template_id', $this->input('requisition_template_id'))
            ],

            'requisition_template_id' => [
                'required',
            ],

            'action_ids' => ['array', 'min:1'],
            'action_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('requisition_actions', 'id')
            ]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages(): array
    {
        return [
            'actions.*.integer' => trans('requisitions::validation.integer_item'),
            'actions.*.distinct' => trans('requisitions::validation.distinct_item'),
            'actions.*.exists' => trans('requisitions::validation.invalid_item'),
        ];
    }
}
