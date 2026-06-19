<?php

namespace Modules\SimCharge\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum SimChargeReqPermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'sim_charge_req.view_any';
     case UserTarget = 'sim_charge_req.target.user';
     case DepartmentTarget = 'sim_charge_req.target.department';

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
