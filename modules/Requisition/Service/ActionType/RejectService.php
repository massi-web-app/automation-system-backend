<?php

namespace Modules\Requisition\Service\ActionType;

use Modules\Requisition\DTOs\ApplyActionDTO;
use Modules\Requisition\Contracts\ActionType\ActionProcess;

class RejectService implements ActionProcess
{

     public function validate(ApplyActionDTO $data): void {}

     public function execute(ApplyActionDTO $data): void
     {
          $data->flow->requisition->updateRejectStatus();
     }
}
