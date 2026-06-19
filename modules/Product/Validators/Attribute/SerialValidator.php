<?php

namespace Modules\Product\Validators\Attribute;

use Illuminate\Support\Facades\Pipeline;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Validators\Attribute\Rules\CountItem;
use Modules\Product\Validators\Attribute\Rules\CheckRequired;
use Modules\Product\Validators\Attribute\Rules\HasRecipient;
use Modules\Product\Validators\Attribute\Rules\ValidAttribute;
use Modules\Product\Validators\Attribute\Rules\ValidateAnyValue;

class SerialValidator
{
     public function validateForCreate(AttributeValidationDTO $dto)
     {
          $this->run($dto, [
               CountItem::class,
               ValidAttribute::class,
               CheckRequired::class,
               ValidateAnyValue::class,
          ]);
     }

     public function validateForUpdate(AttributeValidationDTO $dto): void
     {
          $this->run($dto, [
               CountItem::class,
               HasRecipient::class,
               ValidAttribute::class,
               ValidateAnyValue::class,
          ]);
     }

     private function run(AttributeValidationDTO $dto, array $pipes): void
     {
          Pipeline::send($dto)
               ->through($pipes)
               ->thenReturn();
     }
}
