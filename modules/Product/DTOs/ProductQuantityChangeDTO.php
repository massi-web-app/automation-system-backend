<?php

namespace Modules\Product\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class ProductQuantityChangeDTO extends AbstractDTO
{

     public function __construct(
          public readonly int $productId,
          public readonly int $productBatchId,
          public readonly int $changedCount,
     ) {}
}
