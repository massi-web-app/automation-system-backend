<?php

namespace Modules\Product\Validators\Attribute;

use Illuminate\Support\Facades\Pipeline;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Validators\Attribute\Rules\CountItem;
use Modules\Product\Validators\Attribute\Rules\ValidateAnyGeneralValue;
use Modules\Product\Validators\Attribute\Rules\ValidAttribute;

class GeneralValidator
{
     public function validate(AttributeValidationDTO $data): void
     {
          Pipeline::send($data)
               ->through([
                    CountItem::class,
                    ValidAttribute::class,
                    ValidateAnyGeneralValue::class
               ])
               ->thenReturn();
     }
}
