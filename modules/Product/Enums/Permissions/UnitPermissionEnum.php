<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum UnitPermissionEnum: string implements PermissionEnumInterface
{
     case ViewAny = 'unit.view_any';
     case Create = 'unit.create';
     case Update = 'unit.update';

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
          return __('products::message.permissions.' . $this->value);
     }
}
