<?php

namespace Modules\Product\Http\Requests\ProductComposition;

use Illuminate\Foundation\Http\FormRequest;

class DissembleRequest extends FormRequest
{
     public function authorize(): bool
     {
          return true;
     }

     public function rules(): array
     {
          return [
               'date_out' => [
                    'required',
                    'integer',
                    'min:1672531200000',
                    'max:9999999999999',
               ],
               'composition_id' => ['required', 'integer']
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
               'date_out' => [
                    'min' => 'تاریخ وارد شده صحیح نیست.',
                    'max' => 'تاریخ وارد شده صحیح نیست.',
                    'integer' => 'تاریخ وارد شده صحیح نیست.',
               ],
          ];
     }
}
