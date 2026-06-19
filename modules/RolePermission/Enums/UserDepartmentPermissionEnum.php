<?php

namespace Modules\RolePermission\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum UserDepartmentPermissionEnum: string implements PermissionEnumInterface
{
     case Attach = 'user.department.attach';
     case AllowedSync = 'department.allowed_role.sync';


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
