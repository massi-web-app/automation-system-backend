<?php

namespace Modules\SimCharge\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;

class SimChargeTotalDTO extends AbstractDTO
{

     public function __construct(
          public readonly mixed $simCharges,
          public readonly int $totalAmount,
     ) {}
}
