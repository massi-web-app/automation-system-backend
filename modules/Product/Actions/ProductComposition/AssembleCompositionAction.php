<?php

namespace Modules\Product\Actions\ProductComposition;

use Illuminate\Support\Arr;
use Modules\Product\Repositories\ProductCompositionRepository;

class AssembleCompositionAction
{
     public function __construct(
          protected ProductCompositionRepository $repository,
     ) {}

     public function execute(array $data): int
     {
          $items = data_get($data, 'items', []);
          $record = Arr::only($data, ['parent_product_id', 'parent_index_id', 'date_in', 'parent_product_batch_id']);

          $result = Arr::map(
               $items,
               fn(array $item) => array_merge($item, $record)
          );

          return $this->repository->upsert(
               $result,
               uniqueBy: $this->repository->getUniqueBy(),
               update: []
          );
     }
}
