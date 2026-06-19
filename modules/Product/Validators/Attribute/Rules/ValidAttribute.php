<?php

namespace Modules\Product\Validators\Attribute\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttributeValidationDTO;

class ValidAttribute
{

     public function __invoke(AttributeValidationDTO $data, Closure $next)
     {
          $inputs = collect($data->inputAttributes);

          $diff = $inputs->diffKeys($data->productAttributes->keyBy('id'));

          if ($diff->isNotEmpty()) {

               $errors = $diff->map(
                    fn($values, $id) =>  "ویژگی {$id} نامعتبر است برای این محصول"
               );

               throw ValidationException::withMessages([
                    "attributes" => $errors->toArray()
               ]);
          }

          return $next($data);
     }
}
