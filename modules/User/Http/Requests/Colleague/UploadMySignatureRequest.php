<?php

namespace Modules\User\Http\Requests\Colleague;

use Illuminate\Foundation\Http\FormRequest;

class UploadMySignatureRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'signature' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ];
    }

    public function attributes(): array
    {
        $attr = trans('users::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
