<?php

namespace Modules\Product\Validators\Attribute\Rules\Items;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttrValueValidationDTO;
use Modules\Product\Models\ProductAttributeValue;

class CheckUnique
{

     public function __invoke(AttrValueValidationDTO $data, Closure $next)
     {

          $attribute = $data->attribute;
          $values = $data->values;

          if (!$attribute->is_unique) return $next($data);


          if (count($values) !== count(array_unique($values))) {
               throw ValidationException::withMessages([
                    "attributes" => "{$attribute->name} یک ویژگی یکتا بوده ولی برای آن مقدار تکراری وارد شده است"
               ]);
          }


          foreach ($values as $index => $value) {

               $exists = ProductAttributeValue::where('product_attribute_id', $attribute->id)
                    ->where('value', $value)
                    ->exists();

               if (!$exists) continue;

               ++$index;

               throw ValidationException::withMessages([
                    "attributes" => "{$attribute->name} یک ویژگی یکتا بوده ولی برای آیتم {$index} آن مقداری وارد شده که از قبل وجود دارد"
               ]);
          }


          return $next($data);
     }
}
