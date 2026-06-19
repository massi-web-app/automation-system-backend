<?php

namespace Modules\Product\Validators\CategoryAttribute\Rules;

use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Modules\Product\Repositories\ReceiptItemRepository;

class UsedInReceiptItem
{

     public function __construct(
          private ReceiptItemRepository $receiptItemRepo,
     ) {}

     public function __invoke(Collection $attrValues, Closure $next)
     {
          if ($attrValues->isEmpty()) return $next($attrValues);

          if ($this->receiptExists($attrValues)) {
               throw ValidationException::withMessages([
                    "receipt" => "این ویژگی دارای مقادیری بوده که برای آن‌ها رسید صادر گردیده به همین علت امکان حذف وجود ندارد"
               ]);
          }

          return $next($attrValues);
     }

     private function receiptExists(Collection $attrValues): bool
     {
          return $this->receiptItemRepo->whereNotExit()
               ->whereFromAttributeValues($attrValues)
               ->exists();
     }
}
