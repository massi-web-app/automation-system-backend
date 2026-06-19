<?php

namespace Modules\Requisition\Http\Requests\TemplateStep;

use Illuminate\Support\Arr;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Requisition\Helpers\RuleHelper;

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
            ],

            'requisition_template_id' => [
                'required',
                RuleHelper::existsInTemplate(),
            ],

            'step_order' => [
                'required',
                'integer',
                RuleHelper::uniqueStepOrderPerTemplate($this->input('requisition_template_id')),
            ],

            'is_active' => [
                'nullable',
                'boolean'
            ],

            'assignment_strategy_id' => [
                'required',
                RuleHelper::existsInStrategy(),
            ],
            'skip_self_approval' => ['nullable', 'boolean'],
            'signature_required' => ['nullable', 'boolean'],
            'receipt_required' => ['nullable', 'boolean'],
            'quote_form_required' => ['nullable', 'boolean'],
        ];
    }

    public function validatedData(): array
    {
        return $this->safe()
            ->merge(['approver_id' => $this->approver_id])
            ->all();
    }

    public function pivotAttribute()
    {
        return $this->safe()
            ->only([
                'step_order',
                'is_active',
                'skip_self_approval',
                'signature_required',
                'receipt_required',
                'quote_form_required',
            ]);
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
