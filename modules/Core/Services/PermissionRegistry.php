<?php

namespace Modules\Core\Services;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

class PermissionRegistry
{
     protected static array $permissions = [];

     public static function register(string ...$enumClasses)
     {
          foreach ($enumClasses as $class) {
               if (is_subclass_of($class, PermissionEnumInterface::class)) {
                    self::$permissions[] = $class;
               }
          }
     }

     public static function all(): array
     {
          return self::$permissions;
     }

     public static function resolve(string $value): PermissionEnumInterface|string|null
     {
          foreach (self::$permissions as $enumClass) {
               $enum = $enumClass::tryFromValue($value);
               if (!is_null($enum)) return $enum;
          }

          throw new \ValueError("No registered permission enum could resolve value: '{$value}'");
     }

     public static function allPermission(): array
     {
          $all = [];
          foreach (self::$permissions as $enumClass) {
               foreach ($enumClass::all() as $enum) {
                    $all[] = $enum;
               }
          }

          return $all;
     }
}
