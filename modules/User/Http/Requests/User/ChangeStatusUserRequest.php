<?php

namespace Modules\User\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\User\Models\User;

class ChangeStatusUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "status" => ["required", Rule::in(User::STATUES)]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
