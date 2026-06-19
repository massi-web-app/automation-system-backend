<?php

namespace Modules\Product\Actions\ProductComposition;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Repositories\ProductCompositionRepository;

class CreateCompositionAction
{
     public function __construct(
          protected ProductCompositionRepository $repository,
     ) {}

     public function execute(array $data): Model
     {
          return $this->repository->create($data);
     }
}
