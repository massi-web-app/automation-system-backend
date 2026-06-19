<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ImageChecker
{
     
     public function check(Model $attribute, mixed $value): void
     {
          if (!$attribute->isImageInputType()) return;

          $validator = Validator::make(
               ['attr' => $value],
               ['attr' => 'bail|required|file|image|mimes:jpg,jpeg,png|max:5120'],
               [],
               [
                    'attr' => "ویژگی عمومی `{$attribute->name}`"
               ]
          );

          if ($validator->fails()) {
               throw new ValidationException($validator);
          }
     }
}
