<?php

namespace Modules\Requisition\Service\AssignmentStrategy\DepartmentManager;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;

class ApproverService implements StrategyApprover
{

     public function __construct(
          private RolePermissionGatewayInterface $rolePermissionGateway,
     ) {}

     public function getValidApprovers(): array
     {
          $role = $this->rolePermissionGateway->getDepartmentManagerRole();

          return array($role->only('name', 'id'));
     }

     public function getType(): string
     {
          return 'role';
     }
}
