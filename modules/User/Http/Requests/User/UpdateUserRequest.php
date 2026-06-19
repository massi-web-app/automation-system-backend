<?php

namespace Modules\User\Http\Requests\User;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\RolePermission\Enums\SystemRole;
use Modules\User\Http\Rules\ManagerNotInSubtree;

class UpdateUserRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $userId = $this->route('user')->id;
        //todo check exists roles and departments

        return [
            //Colleague fields
            "colleague.first_name" => "required|string|max:255",
            "colleague.last_name" => "required|string|max:255",
            "colleague.email" => ["nullable", "string", "email", "max:255", Rule::unique('colleagues', 'email')->ignore($userId, 'user_id')],
            "colleague.national_code" => "nullable|integer",
            "colleague.phone" => ["nullable", "string", "max:15", Rule::unique('colleagues', 'phone')->ignore($userId, 'user_id')],
            "colleague.signature_path" => "nullable|string",

            // User fields
            "user.manager_id" => [$this->validateManager()],
            "user.department_id" => [
                "required",
                "exists:departments,id",
            ],
            "user.role_id" => [
                "bail",
                "required",
                "exists:roles,id",
                $this->validateRule()
            ],
            "user.personal_code" => ["required",  Rule::unique('users', 'personal_code')->ignore($userId)],
            "user.is_main_department" => ['required', 'boolean'],
        ];
    }

    public function attributes()
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    private function IsSystemRole(): bool
    {
        return in_array($this->input('user.role_id'), SystemRole::values());
    }

    private function isUniqueRole(): bool
    {
        return in_array($this->input('user.role_id'), SystemRole::uniqueInDepartment());
    }

    private function validateManager()
    {
        $userId = $this->route('user')->id;

        return Rule::when(
            $this->IsSystemRole(),
            [
                'nullable',
                "exists:users,id",
                Rule::notIn([$userId]),
                new ManagerNotInSubtree($userId, $this->input('user.department_id'))
            ],
            [
                'required',
                "exists:users,id",
                Rule::notIn([$userId]),
                
                Rule::exists('user_department_roles', 'user_id')
                    ->where(fn($query) => $query->where('department_id', $this->input('user.department_id'))),

                new ManagerNotInSubtree($userId, $this->input('user.department_id')),
            ]
        );
    }

    private function validateRule()
    {
        $userId = $this->route('user')->id;

        return Rule::when(
            $this->isUniqueRole(),
            [
                Rule::unique('user_department_roles', 'role_id')
                    ->where(fn($query) => $query->where('department_id', $this->input('user.department_id')))
                    ->ignore($userId, 'user_id')
            ]
        );
    }
}
