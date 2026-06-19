<?php

namespace Modules\SimCharge\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;

class SimChargeRequestDTO extends AbstractDTO
{

     public function __construct(
          public readonly array|Collection $requisitions,
          public readonly array|Collection $simChargeIds,
          public readonly ?int $assignee,
     ) {}
}