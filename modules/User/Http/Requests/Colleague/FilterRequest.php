<?php

namespace Modules\User\Http\Requests\Colleague;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
{

    public function rules(): array
    {
        return [

            'name' => [
                'nullable',
                'string'
            ],

            'national_code' => [
                'nullable',
                'string'
            ],

            'email' => [
                'nullable',
                'string'
            ],

            'phone' => [
                'nullable',
                'string'
            ],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('simCharges::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
