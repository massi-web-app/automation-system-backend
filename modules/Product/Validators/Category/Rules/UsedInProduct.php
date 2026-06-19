<?php

namespace Modules\Product\Validators\Category\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Repositories\ProductRepository;
use Modules\Product\Validators\Category\Exceptions\UsedInProductException;

class UsedInProduct
{
     public function __construct(
          private ProductRepository $productRepo,
     ) {}

     public function __invoke(Model $category, Closure $next)
     {
          if ($this->existsInProduct($category->id)) {
               throw new UsedInProductException();
          }

          return $next($category);
     }

     public function existsInProduct($categoryId): bool
     {
          return $this->productRepo->whereCategory($categoryId)->exists();
     }
}
