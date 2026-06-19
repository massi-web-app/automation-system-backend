<?php

namespace Modules\Requisition\Http\Requests\TemplateStep;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DetachRequest extends FormRequest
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
        return [];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function after(): array
    {
        $templateStep = $this->route('templateStep');

        return [
            function (Validator $validator) use ($templateStep) {
                if ($templateStep->hasFlowOpen()) {
                    $requestNumber = $templateStep->firstActiveRequisitionNumber();
                    $validator->errors()->add(
                        'template_step',
                        "برای این الگو درخواست باز به شماره `$requestNumber` وجود دارد"
                    );
                }
            }
        ];
    }
}
