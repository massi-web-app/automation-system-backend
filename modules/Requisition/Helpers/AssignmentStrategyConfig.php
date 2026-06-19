<?php

namespace Modules\Requisition\Helpers;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class AssignmentStrategyConfig
{
     private static array $records;

     private static function load()
     {
          if (!isset(self::$records)) {
               self::$records = config('strategy');
          }
     }

     private static function getCollection(): Collection
     {
          self::load();

          return collect(self::$records);
     }

     public static function __callStatic(string $method, array $args): ?array
     {
          return self::getCollection()
               ->firstWhere(function ($value, $name) use ($method) {
                    return (Str::camel($name) == $method);
               });
     }

     public static function all(): array
     {
          self::load();
          return self::$records;
     }

     public static function seeder(): array
     {
          return self::getCollection()
               ->map(fn($item) => Arr::except($item, 'factory'))
               ->all();
     }

     public static function names(): array
     {
          return self::getCollection()->keys()->all();
     }

     public static function has(string $type): bool
     {
          return self::getCollection()->has($type);
     }

     public static function get(string $path)
     {
          return data_get(self::getCollection(), "$path");
     }

     public static function getFactory(string $name)
     {
          return data_get(self::getCollection(), "{$name}.factory");
     }
}
