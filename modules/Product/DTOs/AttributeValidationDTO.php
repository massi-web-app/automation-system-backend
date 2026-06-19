<?php

namespace Modules\Product\DTOs;

use Illuminate\Database\Eloquent\Collection;
use Modules\Core\DTOs\AbstractDTO;

class AttributeValidationDTO extends AbstractDTO
{

     public function __construct(
          public readonly array $inputAttributes,
          public readonly Collection $productAttributes,
          public readonly int $productId,
          public readonly int $batchId,
          public readonly ?int $serialItemIndex = null,
     ) {}
}
