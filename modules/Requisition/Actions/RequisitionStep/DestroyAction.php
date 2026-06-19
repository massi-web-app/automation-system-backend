<?php

namespace Modules\Requisition\Actions\RequisitionStep;

use Illuminate\Support\Facades\DB;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Validators\RequisitionStep\DeletionValidator;

class DestroyAction
{
     public function __construct(
          private DeletionValidator $validator
     ) {}

     public function execute(RequisitionStep $step): void
     {

          $this->validator->validate($step);

          DB::beginTransaction();

          $step->stepActions()->delete();

          $step->flows()->delete();

          $step->templateSteps()->forceDelete();

          DB::commit();
     }
}
