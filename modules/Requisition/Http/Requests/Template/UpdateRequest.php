<?php

namespace Modules\Requisition\Http\Requests\Template;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
                'sometimes',
                'string',
                'max:255',
                Rule::unique('requisition_templates', 'title')
                    ->withoutTrashed()
                    ->ignore($this->route('template')),
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_active' => [
                'sometimes',
                'boolean'
            ],

            'requisition_type_id' => [
                'sometimes',
                Rule::exists('requisition_types', 'id')
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
