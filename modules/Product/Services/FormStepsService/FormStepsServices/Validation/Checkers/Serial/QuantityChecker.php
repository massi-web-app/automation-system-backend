<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Product\Models\ProductAttribute;

class QuantityChecker
{
     protected const KEY = "serial_attribute";

     public function check(ProductAttribute $attribute, array $input, int $quantity): void
     {
          if ($quantity > 50) {
               throw ValidationException::withMessages([
                    self::KEY => $this->getMaximumMessage()
               ]);
          }

          if (!$attribute->pivot->is_required) return;

          if (count($input) == $quantity) return;

          $message = $this->generateMessage($attribute->name, $quantity);

          throw ValidationException::withMessages([
               self::KEY => $message
          ]);
     }

     private function generateMessage($name, $quantity): string
     {
          return Str::replaceArray('?', [$name, $quantity], $this->getMessage());
     }

     private function getMessage(): string
     {
          return "تعداد آیتم‌های ویژگی ? بخاطر سریالی بودن ، میبایست برابر با ? باشد";
     }

     private function getMaximumMessage(): string
     {
          return "تعداد از 50 آیتم عبور کرده است";
     }
}
