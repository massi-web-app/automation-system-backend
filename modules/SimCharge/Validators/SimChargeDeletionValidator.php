<?php

namespace Modules\SimCharge\Validators;

use Modules\SimCharge\Models\SimCharge;
use Illuminate\Support\Facades\Pipeline;
use Modules\SimCharge\Validators\Rules\HasAssignment;
use Modules\SimCharge\Validators\Rules\Used;

class SimChargeDeletionValidator
{
     public function validate(SimCharge $simCharge): void
     {
          Pipeline::send($simCharge)
               ->through([
                    Used::class,
                    HasAssignment::class,
               ])
               ->thenReturn();
     }
}
