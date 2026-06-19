<?php

namespace Modules\Requisition\Http\Requests\RequisitionSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Requisition\Enums\ScheduleTypeEnum;
use Modules\Requisition\Http\Rules\ValidSchedulePayload;

class StoreRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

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
            'schedule_type' => [
                'bail',
                'required',
                Rule::enum(ScheduleTypeEnum::class)->except(ScheduleTypeEnum::ALWAYS)
            ],

            'payload' => [
                'bail',
                'required',
                'array',
                'required_array_keys:start,end',
                new ValidSchedulePayload($this->input('schedule_type')),
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
