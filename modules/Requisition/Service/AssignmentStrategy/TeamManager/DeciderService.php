<?php

namespace Modules\Requisition\Service\AssignmentStrategy\TeamManager;

use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\DTOs\RequesterApproverDTO;

class DeciderService implements StrategyDecider
{

     public function __construct(
          private RolePermissionGatewayInterface $rolePermissionGateway
     ) {}

     public function getDecider(RequesterApproverDTO $data): DeciderDTO
     {
          $managerId = $this->rolePermissionGateway
               ->getDirectManagerId(
                    $data->requester->userId,
                    $data->requester->departmentId
               );

          return new DeciderDTO('user', $managerId);
     }
}
