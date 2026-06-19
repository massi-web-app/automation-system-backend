<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum CompositionPermissionEnum: string implements PermissionEnumInterface
{
     case ViewAny = 'product_composition.view_any';
     case Assemble = 'product_composition.assemble';
     case Dissemble = 'product_composition.dissemble';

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
