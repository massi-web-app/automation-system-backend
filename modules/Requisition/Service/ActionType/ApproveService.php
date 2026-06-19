<?php

namespace Modules\Requisition\Service\ActionType;

use Illuminate\Support\Facades\Pipeline;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\DTOs\ApplyActionDTO;
use Modules\Requisition\DTOs\StepDeciderDTO;
use Modules\Requisition\Models\RequisitionFlow;
use Modules\Requisition\Repositories\RequisitionFlow\RequisitionFlowRepository;
use Modules\Requisition\Service\ActionType\Validation\ValidateDynamicStep;
use Modules\Requisition\Service\ActionType\Validation\ValidateRequireQuoteForm;
use Modules\Requisition\Service\ActionType\Validation\ValidateRequireReceipt;
use Modules\Requisition\Service\ActionType\Validation\ValidateRequireSignature;
use Modules\Requisition\Service\Navigator\StepWorkflow;

class ApproveService implements ActionProcess
{
     public function __construct(
          private RequisitionFlowRepository $repository,
          private ValidateDynamicStep $dynamicStepValidator,
     ) {}

     public function validate(ApplyActionDTO $data): void
     {
          Pipeline::send($data)
               ->through([
                    ValidateRequireSignature::class,
                    ValidateRequireQuoteForm::class,
                    ValidateRequireReceipt::class,
               ])
               ->thenReturn();
     }

     public function execute(ApplyActionDTO $data): void
     {
          $flow = $data->flow;

          if ($this->handleFlowBack($flow)) {
               return;
          }

          $stepWorkflow =  $this->getStepWorkflow($flow);

          if ($this->handleEndOfStep($flow, $stepWorkflow)) {
               return;
          }

          $flow->setPendingRequisition();
          $this->signIfRequirement($flow);

          $this->handleStep($flow->requisition_id, $stepWorkflow, $data->inputData);
     }


     private function handleFlowBack(RequisitionFlow $flow): bool
     {
          if (!$flow->hasFlowBack()) {
               return false;
          }

          $flow->duplicateToSourceFlowBack()->save();
          $flow->setPendingRequisition();
          return true;
     }

     private function handleEndOfStep(RequisitionFlow $flow, StepWorkflow $stepWorkflow): bool
     {
          if (!$stepWorkflow->isEnd()) {
               return false;
          }

          $flow->approveRequisition();
          return true;
     }

     private function handleStep(int $requisitionId, StepWorkflow $stepWorkflow, array $input): void
     {
          $stepDecider = $stepWorkflow->getStepDecider();

          if ($stepWorkflow->isDynamic()) {
               $this->handleDynamicStep($requisitionId, $stepDecider, $input);
               return;
          }

          $this->repository->createFromStepDecider($requisitionId, $stepDecider);
     }

     private function handleDynamicStep(int $requisitionId, StepDeciderDTO $stepDecider, array $input): void
     {
          $userId = data_get($input, 'user_id');
          $this->dynamicStepValidator->validate($stepDecider->step, $userId);

          $this->repository->createFromStepDecider($requisitionId, $stepDecider, $userId);
     }

     private function getStepWorkflow(RequisitionFlow $flow): StepWorkflow
     {
          return StepWorkflow::make($flow->requisition, $flow->templateStep);
     }

     private function signIfRequirement(RequisitionFlow $flow): void
     {
          if (!$flow->templateStep->signature_required) return;
          $flow->update(['is_signed' => true]);
     }
}
