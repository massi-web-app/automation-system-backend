<?php

namespace Modules\Department\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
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

            'title' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('departments', 'title')
                    ->ignore($this->department)
            ],

            'parent_id' => [
                'nullable',
                Rule::exists('departments', 'id')->withoutTrashed(),
                Rule::notIn($this->department->id)
            ],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('departments::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
