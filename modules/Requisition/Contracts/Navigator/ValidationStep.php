<?php

namespace Modules\Requisition\Contracts\Navigator;

use Closure;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;


interface ValidationStep
{
     public function handle(StepFinderValidatorDTO $dto, Closure $next): ValidationResult;
}
