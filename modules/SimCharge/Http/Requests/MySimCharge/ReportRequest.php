<?php

namespace Modules\SimCharge\Http\Requests\MySimCharge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\UsageStatusEnum;
use Modules\SimCharge\Http\Rules\SimChargeRelatedToUser;

class ReportRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {

        return [

            'sim_charge_id' => [
                'required',
                'integer',
                Rule::exists('sim_charges', 'id')
                    ->where('usage_status', UsageStatusEnum::USED),
            ],

            'description' => [
                'required',
                'string',
                'max:30000'
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
