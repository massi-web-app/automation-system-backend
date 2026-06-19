<?php

namespace Modules\Department\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum DepartmentPermission: string implements PermissionEnumInterface
{

     case ViewAny = 'department.view_any';
     case Create = 'department.create';
     case Update = 'department.update';
     case View = 'department.view';
     case Delete = 'department.delete';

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
          return __('departments::message.permissions.' . $this->value);
     }
}
