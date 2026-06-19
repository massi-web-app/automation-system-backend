<?php

namespace Modules\RolePermission\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\RolePermission\Validation\ValidateGrantableRoles;

class SyncPermissionRequest extends FormRequest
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
        return [
            'permissions' => ['present', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id', 'distinct'],
        ];
    }

    public function after(): array
    {
        return [
            new ValidateGrantableRoles($this->route('role')),
        ];
    }

    public function attributes(): array
    {
        $attr = trans('role-permissions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
