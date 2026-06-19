<?php

namespace Modules\SimCharge\Http\Requests\MySimCharge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SimCharge\Enums\TargetKindEnum;
use Modules\SimCharge\Http\Rules\ValidTargetId;

class StoreRequest extends FormRequest
{

    public function rules(): array
    {

        return [

            'requested_amount' => [
                'required',
                'integer'
            ],

            'target_kind' => [
                'bail',
                'required',
                Rule::enum(TargetKindEnum::class)
            ],

            'target_id' => [
                'present',
                new ValidTargetId($this->getTargetKind())
            ],

            'operator_id' => [
                'required',
                Rule::exists('operators', 'id'),
            ],

            'user_note' => [
                'nullable',
                'string',
                'max:30000'
            ],

        ];
    }

    private function getTargetKind()
    {
        return $this->input('target_kind');
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
