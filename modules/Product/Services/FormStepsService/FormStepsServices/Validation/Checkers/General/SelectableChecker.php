<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class SelectableChecker
{
     protected const KEY = "general_attribute";

     public function check(Model $attribute, mixed $value): void
     {
          $options = $this->getOptions($attribute);

          if ($options->contains($value)) return;

          throw ValidationException::withMessages([
               self::KEY => $this->generateMessage($attribute->name)
          ]);
     }

     private function getOptions(Model $attribute): Collection
     {
          return $attribute->selectedOptions;
     }

     private function generateMessage($name): string
     {
          return Str::replaceArray('?', [$name], $this->getMessage());
     }

     private function getMessage(): string
     {
          return "ویژگی ? یک ويژگی انتخابی است و مقدار آن درست وارد نشده است";
     }
}
