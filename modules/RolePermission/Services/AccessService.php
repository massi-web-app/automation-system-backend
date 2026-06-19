<?php

namespace Modules\RolePermission\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Repositories\PermissionRepository;

class AccessService
{

    public function __construct(
        private PermissionRepository $repository,
    ) {}

    public function userHasPermission(Model $user, array|int $permissionIds): bool
    {
        $permissions = $this->getPermissions($user);

        return $permissions->has($permissionIds);
    }

    public function userHasAnyPermission(Model $user, array $permissionIds): bool
    {
        $permissions = $this->getPermissions($user);

        return $permissions->hasAny($permissionIds);
    }


    public function hasRoleManagerSystem(Model $user): bool
    {
        $roles = $user->roles;

        return $roles
            ->where('name', SystemRole::ManagerSystem->label())
            ->isNotEmpty();
    }


    public function getUserPermissions(Model $user): Collection
    {
        $roleIds = $user->role_ids;

        return $this->repository->whereRoles($roleIds)
            ->get();
    }

    public function allPermission()
    {
        return $this->repository->get();
    }

    private function getPermissions(Model $user): Collection
    {
        $roleIds = $user->role_ids;

        return $this->repository->whereRoles($roleIds)
            ->pluck('name', 'id');
    }
}
