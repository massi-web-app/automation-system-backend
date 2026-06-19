<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers;

use Illuminate\Validation\ValidationException;

class StepDataChecker
{
     protected const KEY = "attributes";

     public function check(?int $productCategoryId, ?int $quantity): void
     {
          if (is_null($productCategoryId)) {
               throw ValidationException::withMessages([
                    self::KEY => $this->getProductCategoryMessage()
               ]);
          }

          if (is_null($quantity)) {
               throw ValidationException::withMessages([
                    self::KEY => $this->getQuantityMessage()
               ]);
          }
     }

     private function getProductCategoryMessage(): string
     {
          return "شناسه دسته‌بندی  برای اعتبارسنجی الزامی است.";
     }

     private function getQuantityMessage(): string
     {
          return "تعداد برای اعتبار سنجی الزامی است.";
     }
}
