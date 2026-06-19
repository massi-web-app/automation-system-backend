<?php

namespace Modules\Requisition\Service\AssignmentStrategy\ExactlyUser;

use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\RequesterStepDTO;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\DTOs\RequesterApproverDTO;

class DeciderService implements StrategyDecider
{

     public function getDecider(RequesterApproverDTO $data): DeciderDTO
     {
          return new DeciderDTO(
               $data->approver->approverType,
               $data->approver->approverId
          );
     }
}
