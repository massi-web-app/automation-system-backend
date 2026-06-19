<?php

namespace Modules\User\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum UserPermissionEnum: string implements PermissionEnumInterface
{
     case ViewOnlySystem = 'user.view_only_system';
     case Create = 'user.create';
     case Update = 'user.update';
     case StatusUpdate = 'user.status.update';
     case Delete = 'user.delete';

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
          return __('users::message.permissions.' . $this->value);
     }
}
