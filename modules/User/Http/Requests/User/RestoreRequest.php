<?php

namespace Modules\User\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\User\Http\Rules\IsManagerInDepartment;

class RestoreRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [

            'department_id' => [
                'required',
                Rule::exists('departments', 'id')
            ],

            'manager_id' => [
                'required',
                new IsManagerInDepartment($this->input('department_id'))
            ],

            'role_id' => [
                'required',
                Rule::exists('department_allowed_roles')->where('department_id', $this->input('department_id'))
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages()
    {
        return [
            'role_id.exists' => 'نقش وارد شده در این دپارتمان مجاز نیست',
        ];
    }
}
