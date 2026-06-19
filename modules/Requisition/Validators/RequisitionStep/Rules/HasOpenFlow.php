<?php

namespace Modules\Requisition\Validators\RequisitionStep\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionStep;

class HasOpenFlow
{

     public function __invoke(RequisitionStep $step, Closure $next)
     {
          if ($this->hasOpenFlow($step)) {

               throw ValidationException::withMessages([
                    "flows" => "درخواستی وجود دارد که این مرحله در آن در جریان هست"
               ]);
          }

          return $next($step);
     }

     private function hasOpenFlow(RequisitionStep $step): bool
     {
          return $step->flows?->whereNull('requisition_action_id')->isNotEmpty();
     }
}
