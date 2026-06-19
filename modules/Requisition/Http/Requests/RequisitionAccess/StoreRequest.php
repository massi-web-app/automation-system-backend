<?php

namespace Modules\Requisition\Http\Requests\RequisitionAccess;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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

            'setting_id' => [
                'required',
                Rule::exists('requisition_settings', 'id')
            ],

            'resource' => [
                'bail',
                'required',
                'array',
                'required_array_keys:type,id',
            ],

            'resource.type' => [
                'bail',
                'required',
                Rule::in('requisition_template', 'requisition_type'),
            ],

            'resource.id' => [
                'bail',
                'required',
                Rule::exists(Str::plural($this->input('resource.type')), 'id')
            ],

            'target' => [
                'bail',
                'required',
                'array',
                'required_array_keys:type',
            ],

            'target.type' => [
                'bail',
                'required',
                Rule::in('user', 'department', 'role', 'all'),
            ],

            'target.id' => [
                'bail',
                'required_unless:target.type,all',
                'prohibited_if:target.type,all',
                Rule::exists(Str::plural($this->input('target.type')), 'id')
            ],

            'is_active' => [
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
