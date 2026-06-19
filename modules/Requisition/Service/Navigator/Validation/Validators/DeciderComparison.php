<?php

namespace Modules\Requisition\Service\Navigator\Validation\Validators;

use Closure;
use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Contracts\Navigator\ValidationStep;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;

class DeciderComparison implements ValidationStep
{

     public function handle(StepFinderValidatorDTO $dto, Closure $next): ValidationResult
     {
          if ($this->isSameDecider($dto->decider, $dto->nextDecider)) {
               return ValidationResult::skip();
          }

          return $next($dto);
     }

     private function isSameDecider(DeciderDTO $decider, ?DeciderDTO $nextDecider): bool
     {

          if (is_null($nextDecider)) return false;

          return ($decider->deciderType == $nextDecider->deciderType)
               &&
               ($decider->deciderId == $nextDecider->deciderId);
     }
}
