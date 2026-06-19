<?php

namespace Modules\SimCharge\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;

class SimChargeAssignDTO extends AbstractDTO
{

     public function __construct(
          public readonly Collection $simCharges,
          public readonly int $total,
     ) {}
}
