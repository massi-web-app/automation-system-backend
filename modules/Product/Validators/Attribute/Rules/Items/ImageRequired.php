<?php

namespace Modules\Product\Validators\Attribute\Rules\Items;

use Closure;
use Illuminate\Contracts\Validation\Validator as ContractValidator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttrValueValidationDTO;

class ImageRequired
{

     public function __invoke(AttrValueValidationDTO $data, Closure $next)
     {
          $attribute = $data->attribute;

          if (!$attribute->isImageInputType()) return;

          $validator = $this->makeValidator($data->values, $attribute->name);

          if ($validator->fails()) {
               throw new ValidationException($validator);
          }

          return $next($data);
     }

     private function makeValidator(array $data, string $attributeName): ContractValidator
     {
          return Validator::make(
               ['images' => $data],
               [
                    'images' => ['required', 'array'],
                    'images.*' => ['bail', 'required', 'image', 'max:5120']
               ],
               [],
               [
                    'images.*' => "ویژگی `{$attributeName}`"
               ]
          );
     }
}
