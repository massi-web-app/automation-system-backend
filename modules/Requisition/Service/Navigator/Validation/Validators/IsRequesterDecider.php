<?php

namespace Modules\Requisition\Service\Navigator\Validation\Validators;

use Closure;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Contracts\Navigator\ValidationStep;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;

class IsRequesterDecider implements ValidationStep
{

     public function handle(StepFinderValidatorDTO $dto, Closure $next): ValidationResult
     {
          if ($this->isRequesterUserDecider($dto)) {
               return ValidationResult::skip();
          }

          return $next($dto);
     }

     private function isRequesterUserDecider($dto): bool
     {
          return ($dto->decider->deciderType === 'user')
               &&
               ($dto->decider->deciderId === $dto->requester->userId);
     }
}
