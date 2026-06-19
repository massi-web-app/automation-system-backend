<?php

namespace Modules\SimCharge\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum SimChargePermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'sim_charge.view_any';
     case Create = 'sim_charge.create';
     case Update = 'sim_charge.update';
     case Delete = 'sim_charge.delete';
     case ViewOwn = 'sim_charge.view_own';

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
          return __('simCharges::message.permissions.' . $this->value);
     }
}
