<?php

namespace Modules\Product\Validators\Composition;

use Illuminate\Support\Facades\Pipeline;
use Modules\Product\Models\ProductComposition;
use Modules\Product\Validators\Composition\Rules\UsedInReceipt;

class DeletionValidator
{
     public function validate(ProductComposition $composition): void
     {
          Pipeline::send($composition)
               ->through([
                    UsedInReceipt::class
               ])
               ->thenReturn();
     }
}
