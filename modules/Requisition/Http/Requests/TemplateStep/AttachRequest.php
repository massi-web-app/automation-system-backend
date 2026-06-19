<?php

namespace Modules\Requisition\Http\Requests\TemplateStep;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Requisition\Constants\StepConst;
use Modules\Requisition\Constants\TemplateStepConst;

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
        $templateId = $this->route('template')?->id;

        return [

            'step_order' => [
                'required',
                'integer',
                Rule::unique(TemplateStepConst::TABLE)
                    ->where(fn($query) => $query->where(TemplateStepConst::TEMPLATE_ID, $templateId))
            ],

            'requisition_step_id' => [
                'required',

                Rule::exists(StepConst::TABLE, 'id'),
            ],

            'skip_self_approval' => ['nullable', 'boolean'],
            'signature_required' => ['nullable', 'boolean'],
            'receipt_required' => ['nullable', 'boolean'],
            'quote_form_required' => ['nullable', 'boolean'],
        ];
    }

    public function pivotAttribute()
    {
        return $this->safe()
            ->only([
                'step_order',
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
