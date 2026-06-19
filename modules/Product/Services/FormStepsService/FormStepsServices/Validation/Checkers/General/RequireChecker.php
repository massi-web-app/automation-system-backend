<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class RequireChecker
{
     protected const KEY = "general_attribute";

     public function check(array $input, Collection $attributes): void
     {
          $requireAttributes = $attributes->where(function ($attr) {
               return $attr->pivot->is_required == true;
          });

          $maxCount = $attributes->count();
          $minCount = $requireAttributes->count();

          if ($this->isCountInvalid($input, $maxCount, $minCount)) {
               throw ValidationException::withMessages([
                    self::KEY => $this->generateCountMessage($maxCount, $minCount)
               ]);
          }

          $missingIds = $requireAttributes->pluck('name', 'id')
               ->diffKeys(Arr::whereNotNull($input));

          if ($missingIds->isNotEmpty()) {

               $messages = $missingIds->map(
                    fn($value) =>  $this->generateInvalidMessage($value)
               );

               throw ValidationException::withMessages([
                    self::KEY => $messages->toArray()
               ]);
          };
     }

     private function isCountInvalid(array $input, int $maxCount, int $minCount): bool
     {
          return (count($input) > $maxCount) || (count($input) < $minCount);
     }

     private function generateCountMessage($maxCount, $minCount): string
     {
          return Str::replaceArray('?', [$minCount, $maxCount], $this->getCountMessage());
     }

     private function getCountMessage(): string
     {
          return "تعداد ویژگی عمومی وارد شده صحیح نیست و میابیست بین ? و ? باشد";
     }

     private function generateInvalidMessage(string $value): string
     {
          return Str::replaceArray('?', [$value], $this->getInvalidMessage());
     }

     private function getInvalidMessage(): string
     {
          return "ارسال ویژگی عمومی ? در این دسته بندی اجباری است";
     }
}
