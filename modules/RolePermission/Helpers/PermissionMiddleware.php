<?php

namespace Modules\RolePermission\Helpers;

use BackedEnum;

class PermissionMiddleware
{
     public static function any(BackedEnum ...$permissions): string
     {
          return 'check.permission:any,' . self::implodePermissions($permissions);
     }

     public static function all(BackedEnum ...$permissions): string
     {
          return 'check.permission:all,' . self::implodePermissions($permissions);
     }

     private static function implodePermissions(array $permissions): string
     {
          return implode(
               ',',
               array_map(
                    fn($permission) => $permission->value,
                    $permissions
               )
          );
     }
}
