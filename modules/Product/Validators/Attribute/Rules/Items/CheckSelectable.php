<?php

namespace Modules\Product\Validators\Attribute\Rules\Items;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttrValueValidationDTO;

class CheckSelectable
{

     public function __invoke(AttrValueValidationDTO $data, Closure $next)
     {

          $attribute = $data->attribute;
          $values = $data->values;

          if (!$attribute->is_selectable) return $next($data);

          $validOptionIds = $attribute->selectedOptions->pluck('id')->all();

          foreach ($values as $index => $value) {
               if (in_array($value, $validOptionIds)) continue;

               ++$index;

               throw ValidationException::withMessages([
                    "attributes" => "{$attribute->name} یک ویژگی انتخابی بوده و مقدار درست برای آیتم {$index} آن وارد نشده است"
               ]);
          }

          return $next($data);
     }
}
