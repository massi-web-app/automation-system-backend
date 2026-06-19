<?php

namespace Modules\Product\Validators\CategoryAttribute\Info;

use Closure;
use Modules\Product\DTOs\AttrValueCheckerDTO;

class HasAttributeValue
{

     public function __invoke(AttrValueCheckerDTO $data, Closure $next)
     {
          $values = $data->attrValues;

          if ($values->isNotEmpty()) {
               $data->result->addWarning(
                    'attribute_value',
                    "برای این ویژگی {$values->count()} مقدار وارد گردیده است که در صورت تایید حذف میشوند"
               );
          }

          return $next($data);
     }
}
