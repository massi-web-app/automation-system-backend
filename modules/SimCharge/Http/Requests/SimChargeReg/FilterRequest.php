<?php

namespace Modules\SimCharge\Http\Requests\SimChargeReg;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\TargetKindEnum;

class FilterRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'requested_by' => [
                'nullable',
                'integer'
            ],

            'requested_amount' => [
                'nullable',
                'integer'
            ],

            'assigned_amount' => [
                'nullable',
                'integer'
            ],

            'operator_id' => [
                'nullable',
                Rule::exists('operators', 'id')
            ],

            'target_kind' => [
                'nullable',
                Rule::enum(TargetKindEnum::class)
            ],

            'target_type' => ['nullable', 'in:user,department'],
            'target_id' => ['required_with:target_type', 'integer'],

            'start_date' => ['nullable', 'integer'],
            'end_date' => ['nullable', 'integer'],

            'sim_charge.code' => ['nullable', 'string'],
            'sim_charge.amount' => ['nullable', 'integer'],

            'operator.name' => ['nullable', 'string'],

            'sorts' => ['nullable', 'array:created_at,operator,requested_amount,assigned_amount', 'requested_by'],
            'sorts.*' => ['in:asc,desc'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
