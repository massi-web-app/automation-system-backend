<?php

namespace Modules\Requisition\Service\Navigator;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Modules\Requisition\Service\Template\RequisitionTemplateService;

class StepNavigator
{
     private Collection $steps;
     private ?Model $currentStep;
     private ?Pivot $currentPivot;


     public function __construct(
          int $templateId,
          private RequisitionTemplateService $templateService,
     ) {
          $template = $templateService->find($templateId);
          $this->steps = $template->steps ?: collect();
          $this->setCurrentStep($this->first());
     }

     public function current(): ?Model
     {
          return $this->currentStep;
     }

     public function getTemplateStep(): ?Model
     {
          return $this->currentPivot;
     }

     public function first(): ?Model
     {
          return $this->steps->first();
     }

     public function hasCurrent(): bool
     {
          return !is_null($this->currentStep);
     }

     public function hasSteps(): bool
     {
          return $this->steps->isNotEmpty();
     }

     public function next(): ?Model
     {
          if (!$this->currentPivot) return $this->first();

          return $this->steps->first(
               fn($step) => $step->getStepOrder() > $this->currentPivot->step_order
          );
     }

     public function goToNext(): void
     {
          $next = $this->next();
          $this->setCurrentStep($next);
     }

     public function all()
     {
          return $this->steps;
     }

     public function goToStep(int $templateStepId)
     {
          $found = $this->foundOrFail($templateStepId);
          $this->setCurrentStep($found);
     }

     public function goToAfter(int $templateStepId): void
     {
          $this->goToStep($templateStepId);
          $this->goToNext();
     }

     public function getCurrentAfter(int $templateStepId): ?Model
     {
          $this->goToAfter($templateStepId);
          return $this->current();
     }

     public function getAllAfter(int $templateStepId): Collection
     {
          $found = $this->foundOrFail($templateStepId);

          return $this->steps->filter(
               fn($step) => $step->getStepOrder() > $found->getStepOrder()
          )->values();
     }

     public function getAllAfterCurrent(): Collection
     {
          if (!$this->currentPivot) return collect();

          return $this->steps->filter(
               fn($step) => $step->getStepOrder() >= $this->currentPivot->step_order
          )->values();
     }

     public function getNextStep(): ?Model
     {
          return $this->next();
     }

     private function setCurrentStep($step): void
     {
          $this->currentStep = $step;
          $this->currentPivot = $step?->pivot ?? null;
     }

     private function foundStep($templateStepId)
     {
          return $this->steps->first(
               fn($step) => $step->getPivotId() === $templateStepId
          );
     }

     private function foundOrFail(int $templateStepId)
     {
          $foundStep =  $this->steps->first(
               fn($step) => $step->getPivotId() === $templateStepId
          );

          if (!$foundStep) {
               throw new \InvalidArgumentException("The given template step (ID: {$templateStepId}) does not belong to template");
          }

          return $foundStep;
     }
}
