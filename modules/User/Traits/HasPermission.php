<?php

namespace Modules\User\Traits;

use UnitEnum;
use BackedEnum;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\Access\AccessGatewayInterface;
use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

trait HasPermission
{

     public function hasPermission(string|Model|PermissionEnumInterface $permission): bool
     {
          return app(AccessGatewayInterface::class)
               ->hasPermission($this, $permission);
     }

     public function hasAnyPermission(array|Enumerable $permissions): bool
     {
          return app(AccessGatewayInterface::class)
               ->hasAnyPermission($this, $permissions);
     }

     public function hasAllPermission(array $permissions): bool
     {
          return app(AccessGatewayInterface::class)
               ->hasAllPermission($this, $permissions);
     }

     public function getPermissions(): Collection
     {
          return app(AccessGatewayInterface::class)->getPermissions($this);
     }

     public function hasFullAccess(): bool
     {
          return app(AccessGatewayInterface::class)->hasFullAccess($this);
     }
}
