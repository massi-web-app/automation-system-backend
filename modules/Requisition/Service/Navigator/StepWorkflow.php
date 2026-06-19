<?php

namespace Modules\Requisition\Service\Navigator;

use Modules\Requisition\DTOs\StepDeciderDTO;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Models\RequisitionTemplateStep;
use Modules\Requisition\Service\Navigator\StepManagerFactory;


class StepWorkflow
{

     private function __construct(
          protected StepManager $stepManager,
          protected ?StepDeciderDTO $stepDecider
     ) {}

     public static function make(Requisition $requisition, ?RequisitionTemplateStep $currentTemplateStep = null)
     {
          $stepManagerFactory = app(StepManagerFactory::class);
          $stepManager = $stepManagerFactory->make($requisition);


          $stepDecider = is_null($currentTemplateStep) ?
               $stepManager->getFirstStep() :
               $stepManager->getNextStep($currentTemplateStep->id);


          return new self($stepManager, $stepDecider);
     }

     public function getStepDecider(): ?StepDeciderDTO
     {
          return $this->stepDecider;
     }

     public function isEnd(): bool
     {
          return is_null($this->stepDecider);
     }

     public function isDynamic(): bool
     {
          return is_null($this->stepDecider?->decider->deciderId);
     }
}
