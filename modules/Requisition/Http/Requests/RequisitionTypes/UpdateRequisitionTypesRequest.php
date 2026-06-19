<?php

namespace Modules\Requisition\Http\Requests\RequisitionTypes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequisitionTypesRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "title" => ["required", "string", "min:2", "max:255", Rule::unique('requisition_types', 'title')->ignore($this->requisitionType)],
        ];
    }
}
