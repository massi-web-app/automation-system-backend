<?php

namespace Modules\Product\Validators\Category;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Pipeline;
use Modules\Product\Validators\Category\Rules\UsedInProduct;
use Modules\Product\Validators\Category\Rules\ChildUsedInProduct;

class DeletionValidator
{
     public function validate(Model $category): void
     {
          Pipeline::send($category)
               ->through([
                    UsedInProduct::class,
                    ChildUsedInProduct::class,
               ])
               ->thenReturn();
     }
}
