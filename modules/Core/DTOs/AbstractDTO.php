<?php

namespace Modules\Core\DTOs;

use ReflectionClass;
use ReflectionProperty;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

abstract class AbstractDTO
{

     public function __construct(...$args) {}

     public static function fromArray(array $data): static
     {
          $data = collect($data)->mapWithKeys(fn($v, $k) => [Str::camel($k) => $v]);

          $reflection = new ReflectionClass(static::class);

          $args = [];

          foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
               $name = $property->getName();
               $type = $property->getType()?->getName();

               $value = $data->get($name);

               if (is_subclass_of($type, AbstractDTO::class) && is_array($value)) {

                    $args[$name] = $type::fromArray($value);
               } elseif (str_ends_with($type, '[]') && is_array($value)) {

                    $dtoClass = rtrim($type, '[]');
                    if (is_subclass_of($dtoClass, AbstractDTO::class)) {
                         $args[$name] = collect($value)->map(fn($item) => $dtoClass::fromArray($item))->toArray();
                    } else {
                         $args[$name] = $value;
                    }
               } else {
                    $args[$name] = $value;
               }
          }

          return new static(...$args);
     }

     public static function make(...$args): static
     {
          if (count($args) === 1 && is_array($args[0]) && array_is_list($args[0])) {
               $args = $args[0];
          }

          $reflection = new ReflectionClass(static::class);
          $parameters = $reflection->getConstructor()?->getParameters() ?? [];

          $finalArgs = [];

          foreach ($parameters as $index => $param) {
               $value = $args[$index] ?? null;

               $type = $param->getType()?->getName();
               if (is_subclass_of($type, AbstractDTO::class) && is_array($value)) {
                    $finalArgs[] = $type::make(...$value);
               } else {
                    $finalArgs[] = $value;
               }
          }

          return new static(...$finalArgs);
     }

     public static function fromRequest(Request $request): static
     {
          return static::fromArray($request->all());
     }

     public static function fromValidated(Request $request): static
     {
          if (!method_exists($request, 'validated')) {
               throw new \InvalidArgumentException('Request does not have validated() method.');
          }

          return static::fromArray($request->validated());
     }

     public function toArray(): array
     {
          return collect(get_object_vars($this))
               ->mapWithKeys(function ($value, $key) {
                    return [Str::snake($key) => $value];
               })
               ->toArray();
     }
}
