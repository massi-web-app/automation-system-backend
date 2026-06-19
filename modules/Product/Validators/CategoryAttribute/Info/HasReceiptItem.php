<?php

namespace Modules\Product\Validators\CategoryAttribute\Info;

use Closure;
use Modules\Product\DTOs\AttrValueCheckerDTO;
use Modules\Product\Repositories\ReceiptItemRepository;

class HasReceiptItem
{

     public function __construct(
          private ReceiptItemRepository $receiptItemRepo,
     ) {}

     public function __invoke(AttrValueCheckerDTO $data, Closure $next)
     {
          $attributeValues = $data->attrValues;

          if ($attributeValues->isEmpty()) return $next($data);

          $count = $this->receiptItemRepo->whereNotExit()
               ->whereFromAttributeValues($attributeValues)
               ->count();

          if ($count != 0) {
               $data->result->addError(
                    'receipt',
                    "برای {$count} آیتم در این ویژگی رسید صادر گردیده است"
               );
          }

          return $next($data);
     }
}
