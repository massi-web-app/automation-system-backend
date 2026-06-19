<?php

namespace Modules\Requisition\DTOs;

use Illuminate\Database\Eloquent\Collection;
use Modules\Core\DTOs\AbstractDTO;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Validators\RequisitionStep\DeletionInfoResult;

class StepDeletionInfoDTO extends AbstractDTO
{

     public function __construct(
          public readonly RequisitionStep $step,
          public readonly DeletionInfoResult $result,
     ) {}
}
