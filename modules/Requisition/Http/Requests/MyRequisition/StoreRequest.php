<?php

namespace Modules\Requisition\Http\Requests\MyRequisition;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Modules\Requisition\Http\Rules\AccessibleInTemplate;
use Modules\Requisition\Http\Rules\ParentRequestRule;
use Modules\Requisition\Models\Requisition;

class StoreRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Requisition::class);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:65535',
            ],

            'department_id' => [
                'required',
                Rule::exists('departments', 'id'),
                Rule::exists('user_department_roles', 'department_id')
                    ->where('user_id', Auth::id())
            ],

            'requisition_template_id' => [
                'bail',
                'required',
                Rule::exists('requisition_templates', 'id'),
                new AccessibleInTemplate($this->input('department_id'))
            ],

            'parent_request_id' => [
                'nullable',
                app(ParentRequestRule::class)
            ],

            'files' => ['nullable', 'array', 'min:1'],

            'files.*.file' => [
                'file',
                File::requisitionFile(),
            ]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
