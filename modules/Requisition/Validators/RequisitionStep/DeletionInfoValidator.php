<?php

namespace Modules\Requisition\Validators\RequisitionStep;

use Illuminate\Support\Facades\Pipeline;
use Modules\Requisition\DTOs\StepDeletionInfoDTO;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Validators\RequisitionStep\DeletionInfoResult;
use Modules\Requisition\Validators\RequisitionStep\Info\CountTemplateStep;
use Modules\Requisition\Validators\RequisitionStep\Info\HasOpenFlow;

class DeletionInfoValidator
{
     public function validate(RequisitionStep $step)
     {

          $data = new StepDeletionInfoDTO($step, new DeletionInfoResult());

          $checker =  Pipeline::send($data)
               ->through([
                    CountTemplateStep::class,
                    HasOpenFlow::class,
               ])
               ->thenReturn();

          return $checker->result;
     }
}
