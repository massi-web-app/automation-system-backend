<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum ProductPermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'product.view_any';
     case Entry = 'product.entry';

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
