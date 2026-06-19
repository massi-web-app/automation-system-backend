<?php

namespace Modules\Requisition\Validators\RequisitionStep\Info;

use Closure;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\DTOs\StepDeletionInfoDTO;

class HasOpenFlow
{

     public function __invoke(StepDeletionInfoDTO $data, Closure $next)
     {
          if ($this->hasOpenFlow($data->step)) {
               $data->result->addError(
                    'flows',
                    "درخواستی وجود دارد که این مرحله در آن در جریان هست"
               );
          }

          return $next($data);
     }

     private function hasOpenFlow(RequisitionStep $step): bool
     {
          return $step->flows?->whereNull('requisition_action_id')->isNotEmpty();
     }
}
