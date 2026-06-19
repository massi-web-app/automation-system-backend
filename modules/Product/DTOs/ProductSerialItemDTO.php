<?php

namespace Modules\Product\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class ProductSerialItemDTO extends AbstractDTO
{

     public function __construct(
          public readonly int $serialItemIndex,
          public readonly int $productId,
          public readonly int $productBatchId,
     ) {}
}
