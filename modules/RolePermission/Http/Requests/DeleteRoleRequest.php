<?php

namespace Modules\RolePermission\Http\Requests;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\RolePermission\Validation\ValidateUsedInStep;
use Modules\RolePermission\Validation\ValidateSystemRoles;
use Modules\RolePermission\Validation\ValidateUsedInUserDepartmentRole;

class DeleteRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }

    public function after(): array
    {
        return [
            new ValidateSystemRoles($this->role?->name),
            new ValidateUsedInUserDepartmentRole($this->role),
            new ValidateUsedInStep($this->role),
        ];
    }
}
