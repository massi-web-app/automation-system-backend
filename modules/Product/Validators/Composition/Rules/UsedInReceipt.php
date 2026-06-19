<?php

namespace Modules\Product\Validators\Composition\Rules;

use Closure;
use Modules\Product\Models\ProductComposition;
use Modules\Product\Repositories\ReceiptItemRepository;
use Modules\Product\Validators\Composition\Exceptions\UsedInReceiptException;

class UsedInReceipt
{
     public function __construct(
          private ReceiptItemRepository $receiptItemRepo,
     ) {}

     public function __invoke(ProductComposition $composition, Closure $next)
     {
          if ($this->existsInReceipt($composition)) {
               throw new UsedInReceiptException();
          }

          return $next($composition);
     }

     public function existsInReceipt(ProductComposition $composition): bool
     {
          return $this->receiptItemRepo->whereProductSerial(
               $composition->child_product_id,
               $composition->child_product_batch_id,
               $composition->child_index_id
          )
               ->whereHasGenerateReceipt()
               ->whereNotExit()
               ->exists();
     }
}
