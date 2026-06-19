<?php

namespace Modules\SimCharge\Http\Requests\SimCharge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Enums\UsageStatusEnum;

class FilterRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'code' => [
                'nullable',
                'string'
            ],

            'created_by' => [
                'nullable',
                Rule::exists('users', 'id')
            ],

            'operator_id' => [
                'nullable',
                Rule::exists('operators', 'id')
            ],

            'amount' => [
                'nullable',
                'integer'
            ],

            'usage_status' => [
                'nullable',
                Rule::enum(UsageStatusEnum::class)
            ],

            'health_status' => [
                'nullable',
                Rule::enum(HealthStatusEnum::class)
            ],

            'start_date' => ['nullable', 'integer'],
            'end_date' => ['nullable', 'integer'],

            'operator.name' => ['nullable', 'string'],

            'sorts' => ['nullable', 'array:created_at,operator,code,health_status,usage_status,created_by,amount'],
            'sorts.*' => ['in:asc,desc'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
