<?php

namespace Modules\RolePermission\Helpers;

use BackedEnum;
use InvalidArgumentException;
use Illuminate\Support\Enumerable;
use Illuminate\Database\Eloquent\Model;
use Modules\RolePermission\Repositories\PermissionRepository;

class AccessHelper
{
     public static function resolvePermissionId(string|BackedEnum|Model $permission): int
     {
          if ($permission instanceof Model) {
               return $permission->id;
          }

          $name = ($permission instanceof BackedEnum) ? $permission->value : $permission;

          $permissionId =  app(PermissionRepository::class)
               ->where('name', $name)
               ->value('id');

          throw_if(
               is_null($permissionId),
               InvalidArgumentException::class,
               "$name is not exists in permissions"
          );

          return $permissionId;
     }

     public static function resolvePermissionIds(array|Enumerable $permissions): array
     {
          $permissions = collect($permissions);

          $first = $permissions->first();

          if ($first instanceof Model) {
               $ids = $permissions->map(fn(Model $permission) => $permission->id);
               return $ids->toArray();
          }

          $names =  ($first instanceof BackedEnum) ?
               $permissions->map(fn(BackedEnum $permission) => $permission->value) :
               $permissions;

          $permissionIds =  app(PermissionRepository::class)
               ->whereIn('name', $names->toArray())
               ->pluck('id');

          throw_if(
               $permissionIds->isEmpty(),
               InvalidArgumentException::class,
               "None of the entered permissions exist."
          );

          return $permissionIds->toArray();
     }
}
