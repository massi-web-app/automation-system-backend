<?php

namespace Modules\Requisition\Http\Requests\Decision;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Requisition\Constants\FlowConst;
use Modules\Requisition\Constants\StepActionConst;
use Modules\Requisition\Validation\ValidateDeciderIsRequester;

class ApplyActionRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (!$this->flow()->relationLoaded('requisition')) {
            $this->flow()->load('requisition', 'templateStep.step', 'templateStep.template');
        }
    }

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

            'requisition_action_id' => [
                'required',
                Rule::exists(StepActionConst::TABLE)
                    ->where(
                        fn($query) => $query
                            ->where(StepActionConst::STEP_ID, $this->stepId())
                            ->where(StepActionConst::TEMPLATE_ID, $this->templateId())
                    ),
            ],

            'flow_back' => [
                'nullable',
                Rule::exists(FlowConst::TABLE, 'id')
                    ->where(
                        fn($query) => $query
                            ->where(FlowConst::REQUISITION_ID, $this->requisitionId())
                            ->whereNot('template_step_id', $this->templateStepId())
                    ),
            ],

            'note' => [
                'nullable',
                'string',
                'max:64000'
            ],

            'signature' => [
                'nullable',
                'string',
                'max:255'
            ],

            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')
            ],

        ];
    }

    // public function after(Validator $validator): array
    // {
    //     if ($validator->fails()) return [];

    //     return [
    //         app(ValidateDeciderIsRequester::class, ['flow' => $this->flow()]),
    //     ];
    // }

    private function flow(): Model
    {
        return $this->route('openFlow');
    }

    private function requisitionId(): mixed
    {
        return $this->flow()->requisition_id;
    }

    private function stepId(): mixed
    {
        return $this->flow()->templateStep->getAttribute('requisition_step_id');
    }

    private function templateId(): mixed
    {
        return $this->flow()->requisition->requisition_template_id;
    }

    private function templateStepId(): mixed
    {
        return $this->flow()->templateStep->id;
    }

    public function getActionId(): int
    {
        return $this->validated('requisition_action_id');
    }

    public function attributes()
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function getUpdateData(): array
    {
        return $this->safe()->merge([
            'decider_type' => 'user',
            'decider_id' => Auth::id()
        ])->except('flow_back');
    }
}
