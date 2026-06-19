<?php

namespace Modules\Product\Actions\ProductComposition;

use Illuminate\Support\Collection;
use Modules\Product\Repositories\ProductCompositionRepository;

class GetLocationAction
{

     public function __construct(
          private ProductCompositionRepository $repository,
     ) {}

     public function execute(int $productId, int $indexId, ?string $filter): Collection
     {

          $query = $this->repository->childProductIndex(
               $productId,
               $indexId
          );

          $query->statusFilter($filter);

          $query->withParentProductAttribute();
          $query->withParentProduct();

          return $query->get();
     }
}
