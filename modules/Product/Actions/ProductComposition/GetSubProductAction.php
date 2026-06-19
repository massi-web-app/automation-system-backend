<?php

namespace Modules\Product\Actions\ProductComposition;

use Illuminate\Support\Collection;
use Modules\Product\Repositories\ProductCompositionRepository;

class GetSubProductAction
{

     public function __construct(
          private ProductCompositionRepository $repository,
     ) {}

     public function execute(int $productId, int $indexId, ?string $filter = null): Collection
     {
          $query = $this->repository->parentProductIndex($productId, $indexId);

          $query->statusFilter($filter);

          $query->with([
               'childrenHierarchy' => function ($q) use ($filter) {
                    $q->statusFilter($filter);
               }
          ]);

          $query->withChildProductAttribute();

          return $query->get();
     }
}
