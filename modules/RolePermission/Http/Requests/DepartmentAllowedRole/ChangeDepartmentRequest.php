<?php

namespace Modules\RolePermission\Http\Requests\DepartmentAllowedRole;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ChangeDepartmentRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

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

            'user_id' => [
                'required',
                Rule::exists('users', 'id'),
            ],

            'from_department_id' => [
                'required',
                Rule::exists('user_department_roles', 'department_id')
                    ->where('user_id', $this->input('user_id')),
            ],

            'department_id' => [
                'required',
                'different:from_department_id',
                Rule::exists('departments', 'id'),
                Rule::unique('user_department_roles')
                    ->where('user_id', $this->input('user_id'))
            ],

            'role_id' => [
                'required',
                Rule::exists('department_allowed_roles')
                    ->where('department_id', $this->input('department_id')),
            ],

            'manager_id' => [
                'required',
                Rule::exists('user_department_roles', 'user_id')
                    ->where('department_id', $this->input('department_id')),
            ],

        ];
    }

    public function attributes()
    {
        $attr = trans('role-permissions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages()
    {
        return [
            'department_id.unique' => 'کاربر در این دپارتمان از قبل وجود دارد',
            'department_id.different' => 'دپارتمان مقصد با دپارتمان فعلی یکسان است',
        ];
    }

    // public function passedValidation()
    // {
    //     $this->safe()
    //         ->merge(['department_id' => $this->input('to_department')])
    //         ->only(['role_id', 'department_id', 'manager_id']);
    // }
}
