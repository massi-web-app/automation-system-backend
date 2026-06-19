<?php

namespace Modules\RolePermission\Gateway;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Illuminate\Database\Eloquent\Model;
use Modules\RolePermission\Helpers\AccessHelper;
use Modules\RolePermission\Services\AccessService;
use Modules\Core\Interfaces\Access\AccessGatewayInterface;
use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

class AccessGateway implements AccessGatewayInterface
{

    public function __construct(
        private AccessService $service,
    ) {}


    public function hasPermission(Model $user, string|Model|PermissionEnumInterface $permission): bool
    {
        $id = AccessHelper::resolvePermissionId($permission);
        return $this->service->userHasPermission($user, $id);
    }

    public function hasAnyPermission(Model $user, array|Enumerable $permissions): bool
    {
        $ids = AccessHelper::resolvePermissionIds($permissions);
        return $this->service->userHasAnyPermission($user, $ids);
    }

    public function hasAllPermission(Model $user, array|Enumerable $permissions): bool
    {
        $ids = AccessHelper::resolvePermissionIds($permissions);
        return $this->service->userHasPermission($user, $ids);
    }

    public function getPermissions(Model $user): Collection
    {
        return $user->hasFullAccess() ?
            $this->service->allPermission() :
            $this->service->getUserPermissions($user);
    }

    public function hasFullAccess(Model $user): bool
    {
        return $this->service->hasRoleManagerSystem($user);
    }
}
