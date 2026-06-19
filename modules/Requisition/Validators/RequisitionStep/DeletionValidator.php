<?php

namespace Modules\Requisition\Validators\RequisitionStep;

use Illuminate\Support\Facades\Pipeline;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Validators\RequisitionStep\Rules\HasOpenFlow;

class DeletionValidator
{
     public function validate(RequisitionStep $step): void
     {
          Pipeline::send($step)
               ->through([
                    HasOpenFlow::class,
               ])
               ->thenReturn();
     }
}
