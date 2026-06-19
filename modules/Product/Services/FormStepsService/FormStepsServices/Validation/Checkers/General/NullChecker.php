<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class NullChecker
{
     protected const KEY = "general_attribute";

     public function check(?Model $attribute, int $index): void
     {
          if (!is_null($attribute)) return;

          throw ValidationException::withMessages([
               self::KEY => $this->generateNotFoundMessage($index)
          ]);
     }

     private function generateNotFoundMessage(int $index): string
     {
          return Str::replaceArray('?', [$index], $this->getNotFoundMessage());
     }

     private function getNotFoundMessage(): string
     {
          return "آیتم ? برای این دسته بندی پیدا نشد";
     }
}
