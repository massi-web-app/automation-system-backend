<?php

namespace Modules\RolePermission\Repositories;

use Modules\RolePermission\Models\Permission;


class PermissionRepository extends AbstractRepository
{

    public function __construct(Permission $permission)
    {
        parent::__construct($permission);
    }

    public function whereRoles(array $roleIds): static
    {
        $this->query->whereHas(
            'roles',
            fn($query) => $query->whereIn('role_id', $roleIds)
        );
        return $this;
    }
}
