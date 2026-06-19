<?php

namespace Modules\Requisition\Http\Requests\RequisitionStepAction;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class AttachRequest extends FormRequest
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

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'requisition_action_id' => [
                'required',

                Rule::exists('requisition_actions', 'id'),

                Rule::unique('requisition_step_actions')
                    ->where('requisition_step_id', $this->input('requisition_step_id'))
                    ->where('requisition_template_id', $this->input('requisition_template_id'))
            ],

            'requisition_step_id' => [
                'required',
                Rule::exists('requisition_steps', 'id'),
            ],

            'requisition_template_id' => [
                'required',
                Rule::exists('requisition_templates', 'id'),
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
