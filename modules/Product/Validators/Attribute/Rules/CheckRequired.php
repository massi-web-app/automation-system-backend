<?php

namespace Modules\Product\Validators\Attribute\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Models\ProductAttribute;

class CheckRequired
{

     public function __invoke(AttributeValidationDTO $data, Closure $next)
     {

          foreach ($data->productAttributes as $attribute) {
               
               if ($this->notRequiredAttribute($attribute)) continue;

               if (in_array($attribute->id, array_keys($data->inputAttributes))) continue;

               throw ValidationException::withMessages([
                    "attributes" => "ویژگی {$attribute->name} برای این محصول اجباری بوده و میبایست که ارسال شود"
               ]);
          }


          return $next($data);
     }

     private function notRequiredAttribute(ProductAttribute $attribute): bool
     {
          return !$attribute->categoryAttributes[0]->is_required;
     }
}
