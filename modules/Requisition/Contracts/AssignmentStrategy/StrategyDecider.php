<?php

namespace Modules\Requisition\Contracts\AssignmentStrategy;

use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\RequesterApproverDTO;

interface StrategyDecider
{
     public function getDecider(RequesterApproverDTO $data): DeciderDTO;
}
