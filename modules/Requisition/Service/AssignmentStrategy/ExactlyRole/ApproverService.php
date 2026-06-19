<?php

namespace Modules\Requisition\Service\AssignmentStrategy\ExactlyRole;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;

class ApproverService implements StrategyApprover
{
     public function __construct(private RolePermissionGatewayInterface $rolePermissionGateway) {}

     public function getValidApprovers(): array
     {
          $roles = $this->rolePermissionGateway->getRoles();

          return $roles->map(
               fn($role) => $role->only('name', 'id')
          )->toArray();
     }

     public function getType(): string
     {
          return 'role';
     }
}
