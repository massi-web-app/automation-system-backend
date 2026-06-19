<?php

namespace Modules\SimCharge\Http\Requests\MySimCharge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\TargetKindEnum;

class FilterRequest extends FormRequest
{

    protected function prepareForValidation(): void
    {
        if ($this->has('is_assigned')) {
            $this->merge([
                'is_assigned' => filter_var($this->is_assigned, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'requested_amount' => [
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

            'is_assigned' => ['nullable', 'boolean'],

            'start_date' => ['nullable', 'integer'],
            'end_date' => ['nullable', 'integer'],

            'sim_charge.code' => ['nullable', 'string'],
            'sim_charge.amount' => ['nullable', 'integer'],

            'operator.name' => ['nullable', 'string'],

            'sorts' => ['nullable', 'array:created_at,operator,requested_amount,assigned_amount'],
            'sorts.*' => ['in:asc,desc'],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
