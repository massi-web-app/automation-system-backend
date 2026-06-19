<?php

namespace Modules\Requisition\Http\Requests\MyRequisition;

use Illuminate\Validation\Rules\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;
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
            'subject' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'description' => [
                'sometimes',
                'string',
                'max:65535',
            ],

            'files' => ['nullable', 'array', 'min:1'],

            'files.*.file' => [
                'file',
                File::requisitionFile(),
            ]

        ];
    }

    public function after(Validator $validator): array
    {
        return [
            function (Validator $validator) {
                if ($this->cannotEditRequisition()) {
                    $validator->errors()->add(
                        'درخواست',
                        'درخواست در وضعیتی قرار دارد که امکان ویرایش وجود ندارد'
                    );
                }
            }
        ];
    }

    private function getRequisition(): Model
    {
        return $this->route('requisition');
    }

    private function cannotEditRequisition(): bool
    {
        return $this->getRequisition()->cannotEditRequisition();
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
