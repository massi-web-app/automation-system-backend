<?php

namespace Modules\RolePermission\Casts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Modules\Core\Interfaces\Permission\PermissionEnumInterface;
use Modules\Core\Services\PermissionRegistry;

class PermissionEnumCast implements CastsAttributes
{

     public function get(Model $model, string $key, mixed $value, array $attributes): ?PermissionEnumInterface
     {
          if (is_null($value)) return null;

          $enum = PermissionRegistry::resolve($value);

          if (!$enum instanceof PermissionEnumInterface) {
               throw new \ValueError("Invalid enum value '{$value}' for permission field '{$key}'.");
          }

          return $enum;
     }

     public function set(Model $model, string $key, mixed $value, array $attributes)
     {
          if ($value instanceof PermissionEnumInterface) {
               return $value->value();
          }

          return $value;
     }
}
