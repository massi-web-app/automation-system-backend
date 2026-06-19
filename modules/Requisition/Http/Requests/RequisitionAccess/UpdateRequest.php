<?php

namespace Modules\Requisition\Http\Requests\RequisitionAccess;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
        // dd();

        return [

            'setting_id' => [
                'sometimes',
                Rule::exists('requisition_settings', 'id')
            ],

            'resource' => [
                'bail',
                'sometimes',
                'array',
                'required_array_keys:type,id',
            ],

            'resource.type' => [
                'bail',
                'required_with:resource',
                Rule::in('requisition_template', 'requisition_type'),
            ],

            'resource.id' => [
                'bail',
                'required_with:resource',
                Rule::exists(Str::plural($this->input('resource.type')), 'id')
            ],

            'target' => [
                'bail',
                'sometimes',
                'array',
                'required_array_keys:type',
            ],

            'target.type' => [
                'bail',
                'required_with:target',
                Rule::in('user', 'department', 'role', 'all'),
            ],

            'target.id' => [
                'bail',
                'nullable',
                Rule::when(fn() => $this->target['type'] !== 'all', [
                    Rule::exists(Str::plural($this->input('target.type')), 'id')
                ], [
                    Rule::in(null)
                ]),

            ],

            'is_active' => [
                'sometimes',
                'nullable',
                'boolean',
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
