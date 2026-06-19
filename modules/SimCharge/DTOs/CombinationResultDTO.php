<?php

namespace Modules\SimCharge\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class CombinationResultDTO extends AbstractDTO
{

     public function __construct(
          public readonly array $combination,
          public readonly int $total,
     ) {}

     public function isEmpty(): bool
     {
          return empty($this->combination);
     }
}
