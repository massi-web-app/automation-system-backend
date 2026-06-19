<?php

namespace Modules\Requisition\Service\Navigator;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\DTOs\DeciderDTO;
use Modules\Requisition\DTOs\RequesterDTO;
use Modules\Requisition\DTOs\StepDeciderDTO;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Service\Decider\DeciderFinder;
use Modules\Requisition\Service\RequisitionStep\RequisitionStepService;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationStepNavigator;

class StepManager
{
     public function __construct(
          private StepNavigator $stepNavigator,
          private RequesterDTO $requester,
          private DeciderFinder $deciderFinder,
          private ValidationStepNavigator $validation,
          private StepManagerResponse $response,
          private RequisitionStepService $stepService,
     ) {}

     public function getFirstStep(): ?StepDeciderDTO
     {
          $this->jumpToUserStep();

          return $this->findStep(
               fn($data) => $this->validation->validateForFirst($data)
          );
     }

     public function getNextStep(int $templateStepId): ?StepDeciderDTO
     {
          $this->stepNavigator->goToAfter($templateStepId);

          return $this->findStep(
               fn($data) => $this->validation->validateForNext($data)
          );
     }

     public function jumpToUserStep(): void
     {
          $relatedStep = $this->stepService->findRelatedStepFor(
               $this->stepNavigator->all(),
               $this->requester->userId,
               $this->requester->roles
          );

          if (is_null($relatedStep) || !$relatedStep->isSkipSelf()) return;

          $this->stepNavigator->goToAfter($relatedStep->getPivotId());
     }

     private function findStep(callable $validator): ?StepDeciderDTO
     {
          while ($this->stepNavigator->hasCurrent()) {

               $decider = $this->getDecider();
               $nextDecider = $this->getNextDecider();

               $result = $this->generateValidator($validator, $decider, $nextDecider);

               if ($result->fail) {
                    throw ValidationException::withMessages(["approver" => $result->error]);
               }

               if ($result->valid) {
                    return $this->generateResponse($decider);
               }

               $this->stepNavigator->goToNext();
          }

          return null;
     }

     private function generateValidator(callable $validator, $decider, $nextDecider): ValidationResult
     {
          return $validator($this->getValidationData($decider, $nextDecider));
     }

     private function generateResponse($decider): StepDeciderDTO
     {
          return $this->response->resolve(
               $this->stepNavigator->current(),
               $decider,
               $this->stepNavigator->getTemplateStep()
          );
     }

     private function getValidationData($decider, $nextDecider): StepFinderValidatorDTO
     {
          return new StepFinderValidatorDTO(
               $this->requester,
               $decider,
               $nextDecider
          );
     }

     private function getNextDecider(): ?DeciderDTO
     {
          $nextStep = $this->stepNavigator->getNextStep();

          return $nextStep ? $this->getDecider($nextStep) : null;
     }

     private function getDecider(?Model $step = null): DeciderDTO
     {
          if (is_null($step)) {
               $step = $this->stepNavigator->current();
          }

          return $this->deciderFinder->find($step, $this->requester);
     }
}
