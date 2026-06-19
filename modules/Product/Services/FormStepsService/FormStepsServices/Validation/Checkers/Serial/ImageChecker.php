<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ImageChecker
{

     public function check(Model $attribute, mixed $items): void
     {
          if (!$attribute->isImageInputType()) return;

          $validator = Validator::make(
               ['items' => $items],
               ['items.*' => 'bail|required|file|image|mimes:jpg,jpeg,png|max:5120'],
               [],
               [
                    'items.*' => ":position از ویژگی سریالی `{$attribute->name}`"
               ]
          );

          if ($validator->fails()) {
               throw new ValidationException($validator);
          }
     }
}
