<?php

namespace Modules\Requisition\Service\Navigator\Validation\Validators;

use Closure;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Contracts\Navigator\ValidationStep;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;

class IsNullDecider implements ValidationStep
{

     public function handle(StepFinderValidatorDTO $dto, Closure $next): ValidationResult
     {
          if (is_null($dto->decider->deciderId)) {
               return ValidationResult::skip();
          }

          return $next($dto);
     }
}
