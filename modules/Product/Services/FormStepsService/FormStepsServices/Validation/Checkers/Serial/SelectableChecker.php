<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class SelectableChecker
{
     protected const KEY = "serial_attribute";

     public function check(Model $attribute, array $items): void
     {
          $invalidItems =  collect($items)
               ->diff($this->getOptionIds($attribute));

          if ($invalidItems->isEmpty()) return;

          $messages = $invalidItems->map(
               fn($item) => $this->generateMessage($attribute->name, $item)
          );
          
          throw ValidationException::withMessages([
               self::KEY => $messages->toArray()
          ]);
     }

     private function getOptionIds(Model $attribute): Collection
     {
          return $attribute->selectedOptions->pluck('id');
     }

     private function generateMessage($name, $item): string
     {
          return Str::replaceArray('?', [$item, $name], $this->getMessage());
     }

     private function getMessage(): string
     {
          return "مقدار ? در ویژگی ? نامعتبر است";
     }
}
