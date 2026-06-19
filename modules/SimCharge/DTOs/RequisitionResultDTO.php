<?php

namespace Modules\SimCharge\DTOs;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Core\DTOs\AbstractDTO;

class RequisitionResultDTO extends AbstractDTO
{

     public function __construct(
          public readonly mixed $chargeRequisitions,
          public readonly int $assignedAmount,
     ) {}
}
