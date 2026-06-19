<?php

namespace Modules\RolePermission\Http\Requests\DepartmentAllowedRole;

use Illuminate\Support\Str;
use Illuminate\Foundation\Http\FormRequest;

class SyncRequest extends FormRequest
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
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'integer', 'distinct', 'exists:roles,id'],
            'departments' => ['required', 'array', 'min:1'],
            'departments.*' => ['required', 'integer', 'distinct', 'exists:departments,id'],
        ];
    }

    public function attributes()
    {
        $attr = trans('role-permissions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
