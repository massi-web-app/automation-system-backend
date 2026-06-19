<?php

namespace Modules\Requisition\Service\Decider;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\DTOs\ApproverDTO;
use Modules\Requisition\DTOs\RequesterDTO;
use Modules\Requisition\DTOs\RequesterApproverDTO;
use Modules\Requisition\Service\AssignmentStrategy\AssignmentStrategyService;

class DeciderFinder
{
     public function __construct() {}

     public function find(Model $step, RequesterDTO $requester)
     {
          
          $deciderService = $this->getDeciderService($step->strategy_code);
          $approver = new ApproverDTO($step->approver_type, $step->approver_id);
          $data = new RequesterApproverDTO(
               $requester,
               $approver
          );
          
          return $deciderService->getDecider($data);
     }

     private function getDeciderService(string $type)
     {
          return AssignmentStrategyService::createDeciderService($type);
     }
}
