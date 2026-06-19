<?php

namespace Modules\Requisition\Collections;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Modules\Requisition\Enums\RequisitionStatusEnum;

class RequisitionCollection extends Collection
{

     public function openStatus(): static
     {
          return $this->whereIn('status', [RequisitionStatusEnum::Draft, RequisitionStatusEnum::Pending]);
     }

     public function closeStatus(): static
     {
          return $this->whereIn('status', [RequisitionStatusEnum::Rejected, RequisitionStatusEnum::Approved]);
     }

     public function sumTotal(): int
     {
          return $this->sum('total');
     }
}
