<?php

namespace Modules\RolePermission\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\RolePermission\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Modules\RolePermission\Http\Rules\CheckValidIsManagerRule;
use Modules\RolePermission\Http\Rules\CheckValidUserDepartmentRule;

class AttachUserDepartmentRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            "user_id" => [
                "required",
                "exists:users,id"
            ],

            "department_id" => [
                "required",
                "exists:departments,id"
            ],

            "role_id" => [
                "bail",
                "required",
                "exists:roles,id",
                new CheckValidUserDepartmentRule(
                    $this->input('department_id'),
                    $this->input('user_id')
                )
            ],

            "manager_id" => [

                Rule::requiredIf(
                    fn() => !Role::whereKey($this->input('role_id'))->uniqueManagerRole()->exists()
                ),

                new CheckValidIsManagerRule(
                    $this->get('department_id'),
                    $this->get('role_id'),
                    $this->get('user_id')
                )
            ],
        ];
    }

    public function attributes()
    {
        $attr = trans('role-permissions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
