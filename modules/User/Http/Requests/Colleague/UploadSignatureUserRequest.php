<?php

namespace Modules\User\Http\Requests\Colleague;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadSignatureUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'signature' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'colleague_id' => 'required|integer|exists:colleagues,id',
        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
