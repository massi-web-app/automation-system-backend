<?php

namespace Modules\User\Http\Requests\Colleague;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateColleagueRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('colleagues')->ignore($this->route('colleague'))
            ],
            "national_code" => "nullable|integer",
            "phone" => [
                "nullable",
                "max:15",
                Rule::unique('colleagues')->ignore($this->route('colleague'))
            ],
            //todo check exists signature path in the folder
            "signature_path" => "nullable"
        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
