<?php

namespace Modules\Product\Validators\Attribute\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttributeValidationDTO;

class CountItem
{


     public function __invoke(AttributeValidationDTO $data, Closure $next)
     {

          if ($this->notValidCount($data)) {
               throw ValidationException::withMessages([
                    "attributes" => "تعداد ویژگی ارسال شده صحیح نمی باشد"
               ]);
          }

          return $next($data);
     }

     private function notValidCount($data): bool
     {
          return count($data->inputAttributes) > $data->productAttributes->count();
     }
}
