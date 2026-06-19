<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Product\Models\ProductAttributeValue;

class UniqueChecker
{

     protected const KEY = "serial_attribute";

     public function check(Model $attribute, array $items): void
     {
          if (!$attribute->is_unique) return;

          $duplicateItems = $this->getDuplicateItem($items);

          $this->validateDuplicateItem($duplicateItems, $attribute->name);

          $duplicateValues = ProductAttributeValue::whereIn('value', $items)->pluck('value');

          $this->validateDuplicateValue($duplicateValues, $attribute->name);
     }

     private function validateDuplicateItem(Collection $items, string $name): void
     {
          if ($items->isEmpty()) return;

          $messages = $items
               ->map(fn($item) => $this->generateDuplicateMessage($name, $item));

          throw ValidationException::withMessages([
               self::KEY => $messages->toArray()
          ]);
     }

     private function validateDuplicateValue(Collection $items, string $name): void
     {
          if ($items->isEmpty()) return;

          $messages = $items
               ->map(fn($value) =>  $this->generateExistsMessage($name, $value));

          throw ValidationException::withMessages([
               self::KEY => $messages->toArray()
          ]);
     }

     private function getDuplicateItem($items): Collection
     {
          return collect($items)->duplicates();
     }

     private function generateDuplicateMessage($name, $item): string
     {
          return Str::replaceArray('?', [$name, $item], $this->getDuplicateMessage());
     }

     private function getDuplicateMessage(): string
     {
          return "ویژگی ? میبایست تمامی آیتم آن یکتا باشد ولی مقدار ? در آن تکرار شده است";
     }

     private function generateExistsMessage($name, $value): string
     {
          return Str::replaceArray('?', [$value, $name], $this->getExistsMessage());
     }

     private function getExistsMessage(): string
     {
          return "مقدار ? در دیتابیس وجود دارد در حالی که میبایست برای ویژگی ? یکتا باشد";
     }
}
