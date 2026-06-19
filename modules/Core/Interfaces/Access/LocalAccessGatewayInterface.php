<?php

namespace Modules\Core\Interfaces\Access;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\Permission\PermissionEnumInterface;


interface LocalAccessGatewayInterface
{
    public function hasPermission(Model $user, string|PermissionEnumInterface|Model $permission): bool;
    public function hasAnyPermission(Model $user, array|Enumerable $permissions): bool;
    public function hasAllPermission(Model $user, array|Enumerable $permissions): bool;
    public function getPermissions(Model $user): Collection;
    public function hasFullAccess(Model $user): bool;
}
