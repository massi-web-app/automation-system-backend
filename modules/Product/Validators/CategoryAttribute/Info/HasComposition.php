<?php

namespace Modules\Product\Validators\CategoryAttribute\Info;

use Closure;
use Modules\Product\DTOs\AttrValueCheckerDTO;
use Modules\Product\Repositories\ProductCompositionRepository;

class HasComposition
{

     public function __construct(
          private ProductCompositionRepository $compositionRepo,
     ) {}

     public function __invoke(AttrValueCheckerDTO $data, Closure $next)
     {
          $attributeValues = $data->attrValues->whereNotNull('serial_item_index');

          if ($attributeValues->isEmpty()) return $next($data);

          $count = $this->compositionRepo
               ->whereFromAttributeValues($attributeValues)
               ->whereNotExit()
               ->count();


          if ($count != 0) {
               $data->result->addError(
                    'composition',
                    "این ویژگی دارای {$count} مورد الحاقیات بوده که میبایست خارج شوند"
               );
          }

          return $next($data);
     }
}
