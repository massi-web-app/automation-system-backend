<?php

namespace Modules\User\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Modules\User\Rules\CheckHasRuleIsUserManagerDepartment;
use Modules\User\Rules\CheckIsExactlyIsMainDepartmentRule;

class   CreateNewUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        //todo check is only one manager into a department
        return [
            // Colleague fields
            "colleague.first_name" => "required|string|max:255",
            "colleague.last_name" => "required|string|max:255",
            "colleague.email" => "nullable|string|email|max:255|unique:colleagues,email",
            "colleague.national_code" => "nullable|integer",
            "colleague.phone" => "nullable|string|max:15|unique:colleagues,phone",
            "colleague.signature_path" => "nullable|string",

            // User fields
            "user.password" => "required|string|min:6",
            "user.manager_id" => ["nullable", "exists:users,id"],
            "user.department_id" => ["required", "exists:departments,id"],
            "user.role_id" => ["bail", "required", "exists:roles,id", new CheckHasRuleIsUserManagerDepartment($this->input('user.department_id'), $this->input('user.manager_id'))],
            "user.personal_code" => ["required", "unique:users,personal_code"],
            "user.is_main_department" => ['required', 'boolean', new CheckIsExactlyIsMainDepartmentRule($this->input('user.role_id'))],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
