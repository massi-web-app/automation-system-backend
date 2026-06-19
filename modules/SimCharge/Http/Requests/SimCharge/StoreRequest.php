<?php

namespace Modules\SimCharge\Http\Requests\SimCharge;

use Illuminate\Validation\Rule;
use Modules\SimCharge\Enums\AmountEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{


    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {

        return [

            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sim_charges')
            ],

            'amount' => [
                'required',
                Rule::enum(AmountEnum::class),
            ],

            'operator_id' => [
                'required',
                Rule::exists('operators', 'id'),
            ],

            'description' => [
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
