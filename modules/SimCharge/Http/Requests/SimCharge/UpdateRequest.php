<?php

namespace Modules\SimCharge\Http\Requests\SimCharge;

use Illuminate\Validation\Rule;
use Modules\SimCharge\Enums\AmountEnum;
use Modules\SimCharge\Enums\OperatorEnum;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Enums\UsageStatusEnum;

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

            'code' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('sim_charges')->ignoreModel($this->simCharge)
            ],

            'amount' => [
                'sometimes',
                Rule::enum(AmountEnum::class),
            ],

            'operator_id' => [
                'sometimes',
                Rule::exists('operators', 'id'),
            ],

            'health_status' => [
                'sometimes',
                Rule::enum(HealthStatusEnum::class),
            ],

            'usage_status' => [
                'sometimes',
                Rule::enum(UsageStatusEnum::class),
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:30000',
            ]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
