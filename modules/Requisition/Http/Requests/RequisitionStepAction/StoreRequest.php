<?php

namespace Modules\Requisition\Http\Requests\RequisitionStepAction;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Requisition\Http\Rules\UniqueActionInStepRule;

class StoreRequest extends FormRequest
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

            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('requisition_actions')
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'action_type_id' => [
                'required',

                Rule::exists('action_types', 'id'),
                $this->checkUniqueAction(),
            ],

            'is_active' => [
                'required',
                'boolean',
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

    public function actionData(): array
    {
        return $this->safe()->only(['title', 'description', 'action_type_id']);
    }

    public function stepActionData(): array
    {
        return $this->safe()->except(['title', 'description', 'action_type_id']);
    }

    private function checkUniqueAction(): UniqueActionInStepRule
    {
        return new UniqueActionInStepRule($this->templateId(), $this->stepId());
    }

    private function templateId()
    {
        return $this->input('requisition_template_id');
    }

    private function stepId()
    {
        return $this->input('requisition_step_id');
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
