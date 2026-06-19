<?php

namespace Modules\Requisition\Service\Navigator;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\StepDeciderDTO;

class StepManagerResponse
{
     public function resolve(Model $step, DeciderDTO $decider, $pivot = null): StepDeciderDTO
     {
          return new StepDeciderDTO($step, $decider, $pivot);
     }
}
