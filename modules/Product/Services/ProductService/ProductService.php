<?php

namespace Modules\Product\Services\ProductService;

use Illuminate\Support\Collection;
use Modules\Product\Repositories\ProductRepository;

class ProductService
{
     public function __construct(
          protected ProductRepository $repository,
     ) {}

     public function search(string $search): Collection
     {
          return $this->repository
               ->where('title', 'LIKE', "%{$search}%")
               ->latest(10)
               ->get();
     }
}
