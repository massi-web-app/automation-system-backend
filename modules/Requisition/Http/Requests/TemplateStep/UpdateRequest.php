<?php

namespace Modules\Requisition\Http\Requests\TemplateStep;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
                'sometimes',
                'boolean'
            ],

            'skip_self_approval' => ['sometimes', 'boolean'],
            'signature_required' => ['sometimes', 'boolean'],
            'receipt_required' => ['sometimes', 'boolean'],
            'quote_form_required' => ['sometimes', 'boolean'],
            'step_order' => ['sometimes', 'integer'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
