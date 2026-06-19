<?php

namespace Modules\Product\Validators\Attribute\Rules;

use Closure;
use Illuminate\Support\Facades\Pipeline;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\DTOs\AttrValueValidationDTO;
use Modules\Product\Validators\Attribute\Rules\Items\CheckRequire;
use Modules\Product\Validators\Attribute\Rules\Items\CheckSelectable;
use Modules\Product\Validators\Attribute\Rules\Items\CheckUnique;
use Modules\Product\Validators\Attribute\Rules\Items\ImageRequired;

class ValidateAnyValue
{

     public function __invoke(AttributeValidationDTO $data, Closure $next)
     {

          foreach ($data->inputAttributes as $id => $values) {

               $attribute = $data->productAttributes->find($id);

               Pipeline::send(new AttrValueValidationDTO(
                    $attribute,
                    $values
               ))
                    ->through([
                         CheckRequire::class,
                         CheckSelectable::class,
                         CheckUnique::class,
                         ImageRequired::class,
                    ])
                    ->thenReturn();
          }

          return $next($data);
     }
}
