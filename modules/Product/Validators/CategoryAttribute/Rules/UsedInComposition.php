<?php

namespace Modules\Product\Validators\CategoryAttribute\Rules;

use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Modules\Product\Repositories\ProductCompositionRepository;

class UsedInComposition
{

     public function __construct(
          private ProductCompositionRepository $compositionRepo,
     ) {}

     public function __invoke(Collection $attrValues, Closure $next)
     {
          $values = $attrValues->whereNotNull('serial_item_index');

          if ($values->isEmpty()) return $next($attrValues);

          if ($this->compositionExists($values)) {
               throw ValidationException::withMessages([
                    "composition" => "این ویژگی دارای مقادیر الحاقی بوده و امکان حذف وجود ندارد"
               ]);
          }

          return $next($attrValues);
     }

     private function compositionExists(Collection $attrValues): bool
     {
          return $this->compositionRepo
               ->whereFromAttributeValues($attrValues)
               ->whereNotExit()
               ->exists();
     }
}
