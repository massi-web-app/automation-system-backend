<?php

namespace Modules\Requisition\Service\AssignmentStrategy\SelectedUserRole;

use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\DTOs\RequesterApproverDTO;

class DeciderService implements StrategyDecider
{

     public function getDecider(RequesterApproverDTO $data): DeciderDTO
     {
          return new DeciderDTO(
               'user',
               null
          );
     }
}
