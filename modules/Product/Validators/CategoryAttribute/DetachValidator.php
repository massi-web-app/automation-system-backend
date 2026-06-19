<?php

namespace Modules\Product\Validators\CategoryAttribute;

use Illuminate\Support\Facades\Pipeline;
use Illuminate\Database\Eloquent\Collection;
use Modules\Product\Validators\CategoryAttribute\Rules\UsedInComposition;
use Modules\Product\Validators\CategoryAttribute\Rules\UsedInReceiptItem;

class DetachValidator
{
     public function validate(Collection $attrValues): void
     {
          Pipeline::send($attrValues)
               ->through([
                    UsedInComposition::class,
                    UsedInReceiptItem::class,
               ])
               ->thenReturn();
     }
}
