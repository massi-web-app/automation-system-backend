<?php

namespace Modules\Requisition\Http\Requests\RequisitionFile;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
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

            'requisition_id' => [
                'required',
                Rule::exists('requisition_flows')
                    ->where('id', $this->input('requisition_flow_id')),
            ],

            'requisition_flow_id' => [
                'required'
            ],

            'files' => ['required', 'array', 'min:1'],

            'files.*.file' => [
                'file',
                File::requisitionFile(),
            ],

            'files.*.is_visible' => [
                'nullable',
                'bool'
            ]
        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
