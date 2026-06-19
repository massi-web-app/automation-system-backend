<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum ProductAttrPermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'product_attribute.view_any';
     case Create = 'product_attribute.create';
     case Update = 'product_attribute.update';
     case Attach = 'product_attribute.attach';
     case Delete = 'product_attribute.delete';
     case ChangePosition = 'product_attribute.change_position';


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
