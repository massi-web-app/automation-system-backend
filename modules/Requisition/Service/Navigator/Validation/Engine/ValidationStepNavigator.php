<?php

namespace Modules\Requisition\Service\Navigator\Validation\Engine;

use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Service\Navigator\Validation\Validators\IsNullDecider;
use Modules\Requisition\Service\Navigator\Validation\Validators\DeciderComparison;
use Modules\Requisition\Service\Navigator\Validation\Validators\NotExistsUserForDecider;

class ValidationStepNavigator
{

     public function __construct(
          private ValidationPipeline $pipeline
     ) {}

     public function validateForFirst(StepFinderValidatorDTO $dto): ValidationResult
     {
          return $this->pipeline->through([
               IsNullDecider::class,
               // IsRequesterDecider::class,
               NotExistsUserForDecider::class,
               DeciderComparison::class
          ])->process($dto);
     }

     public function validateForNext(StepFinderValidatorDTO $dto): ValidationResult
     {
          return $this->pipeline->through([
               // IsRequesterDecider::class,
               NotExistsUserForDecider::class,
               DeciderComparison::class
          ])->process($dto);
     }
}
