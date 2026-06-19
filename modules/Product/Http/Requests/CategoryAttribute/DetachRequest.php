<?php

namespace Modules\Product\Http\Requests\CategoryAttribute;

use Illuminate\Foundation\Http\FormRequest;

class DetachRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'confirmed' => [
                'required',
                'accepted'
            ],

        ];
    }


    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages(): array
    {
        return [
            'confirmed.required' => 'نتیجه تایید ارسال نشده است',
            'confirmed.accepted' => 'این عملیات نیازمند تایید می باشد',
        ];
    }
}
