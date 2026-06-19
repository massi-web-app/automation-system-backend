<?php

namespace Modules\RolePermission\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum RolePermissionEnum: string implements PermissionEnumInterface
{
     case ViewAny = 'role.view_any';
     case Create = 'role.create';
     case Update = 'role.update';
     case Delete = 'role.delete';
     case PermissionSync = 'role.permission.sync';


     public static function all(): array
     {
          return self::cases();
     }

     public static function tryFromValue(string $value): ?self
     {
          return self::tryFrom($value);
     }

     public function value(): string
     {
          return $this->value;
     }

     public function label(): string
     {
          return __('role-permissions::message.permissions.' . $this->value);
     }
}
