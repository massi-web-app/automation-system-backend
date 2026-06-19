<?php

namespace Modules\SimCharge\Services\TargetValidation;

use Modules\SimCharge\Contracts\TargetValidator;

class NullTargetValidator implements TargetValidator
{
     public function validate(mixed $targetId): bool
     {
          return is_null($targetId);
     }
}
