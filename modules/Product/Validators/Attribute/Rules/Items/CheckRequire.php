<?php

namespace Modules\Product\Validators\Attribute\Rules\Items;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttrValueValidationDTO;

class CheckRequire
{

     public function __invoke(AttrValueValidationDTO $data, Closure $next)
     {
          $attribute = $data->attribute;
          $values = $data->values;

          if (!$attribute->pivot->is_required) return $next($data);


          foreach ($values as $index => $value) {

               if (!is_null($value)) continue;

               ++$index;

               throw ValidationException::withMessages([
                    "attributes" => "{$attribute->name} یک ویژگی اجباری بوده ولی برای آیتم {$index} آن مقداری وارد نشده است"
               ]);
          }


          return $next($data);
     }
}
