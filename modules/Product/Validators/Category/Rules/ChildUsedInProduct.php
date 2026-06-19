<?php

namespace Modules\Product\Validators\Category\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Repositories\ProductRepository;
use Modules\Product\Validators\Category\Exceptions\ChildUsedInProductException;

class ChildUsedInProduct
{
     public function __construct(
          private ProductRepository $productRepo,
     ) {}

     public function __invoke(Model $category, Closure $next)
     {
          $ids = $category->getAllChildrenIds();

          if ($this->existsChildInProduct($ids)) {
               throw new ChildUsedInProductException();
          }

          return $next($category);
     }

     public function existsChildInProduct(array $ids)
     {
          return $this->productRepo->whereInCategory($ids)->exists();
     }
}
