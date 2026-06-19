<?php

namespace Modules\Department\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{


    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {

        return [

            'title' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'title')
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
            ],

            'manager_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ]
        ];
    }

    public function messages(): array
    {
        $msg = trans('departments::validation');
        return is_array($msg) ? $msg : [];
    }

    public function attributes(): array
    {
        $attr = trans('departments::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
