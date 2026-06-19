<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum ReceiptPermissionEnum: string implements PermissionEnumInterface
{
     case ViewAny = 'receipt.view_any';
     case Create = 'receipt.create';
     case Update = 'receipt.update';
     case Delete = 'receipt.delete';
     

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
