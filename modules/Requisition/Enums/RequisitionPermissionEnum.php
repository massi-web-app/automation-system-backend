<?php

namespace Modules\Requisition\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum RequisitionPermissionEnum: string implements PermissionEnumInterface
{
     case Management = 'requisition.management';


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
          return __('requisitions::message.permissions.' . $this->value);
     }
}
