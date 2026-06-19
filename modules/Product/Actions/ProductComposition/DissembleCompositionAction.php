<?php

namespace Modules\Product\Actions\ProductComposition;

use Modules\Product\Validators\Composition\DeletionValidator;
use Modules\Product\Repositories\ProductCompositionRepository;

class DissembleCompositionAction
{

     public function __construct(
          private ProductCompositionRepository $repository,
          private DeletionValidator $validator,
     ) {}

     public function execute(int $compositionId, string $dateOut): bool
     {
          $composition = $this->repository
               ->assemble()
               ->findOrFail($compositionId);

          $this->validator->validate($composition);

          $composition->date_out = $dateOut;

          return $composition->save();
     }
}
