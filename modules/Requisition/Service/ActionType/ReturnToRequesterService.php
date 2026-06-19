<?php

namespace Modules\Requisition\Service\ActionType;

use Modules\Requisition\DTOs\ApplyActionDTO;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class ReturnToRequesterService implements ActionProcess
{

     public function __construct(
          protected RequisitionFlowService $flowService,
     ) {}

     public function validate(ApplyActionDTO $data): void {}

     public function execute(ApplyActionDTO $data): void
     {
          $data->flow->requisition->updateReturnStatus();
     }
}
