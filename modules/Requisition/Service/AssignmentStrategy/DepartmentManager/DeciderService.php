<?php

namespace Modules\Requisition\Service\AssignmentStrategy\DepartmentManager;

use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\RequesterApproverDTO;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;

class DeciderService implements StrategyDecider
{

     public function __construct(
          private DepartmentGatewayInterface $departmentGateway,
     ) {}

     public function getDecider(RequesterApproverDTO $data): DeciderDTO
     {
          $manager = $this->departmentGateway
               ->manager($data->requester->departmentId);

          return new DeciderDTO('user', $manager->id);
     }
}
