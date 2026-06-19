<?php

namespace Modules\User\Http\Requests\Colleague;

use Illuminate\Foundation\Http\FormRequest;

class CreateNewColleagueRequest extends FormRequest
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
            "email" => "nullable|string|email|max:255|unique:colleagues,email",
            "national_code" => "nullable|integer",
            "phone" => "nullable|max:15|unique:colleagues,phone",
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
