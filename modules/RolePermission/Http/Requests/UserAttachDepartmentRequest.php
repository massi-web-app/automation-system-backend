<?php

namespace Modules\RolePermission\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserAttachDepartmentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "user_ids" => ["required", "array"],
            "user_ids.*" => ["required", "exists:users,id"],
            "department_id" => ["required", "array"],
            "department_id.*" => ["required", "exists:departments,id"],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('role-permissions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
