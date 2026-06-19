<?php

namespace Modules\Requisition\Http\Requests\Template;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
                'required',
                'string',
                'max:255',
                Rule::unique('requisition_templates')->withoutTrashed(),
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_active' => [
                'nullable',
                'boolean'
            ],

            'requisition_type_id' => [
                'required',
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
