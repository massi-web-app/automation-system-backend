<?php

namespace Modules\Requisition\Service\RequisitionFlow;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\DTOs\WorkflowDTO;
use Modules\Requisition\DTOs\WorkflowFileDTO;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\CreateRequisitionFlowDTO;
use Modules\Requisition\Service\Navigator\StepNavigator;
use Modules\Requisition\Service\Navigator\StepManagerFactory;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Service\RequisitionStep\RequisitionStepService;
use Modules\Requisition\Repositories\RequisitionFlow\RequisitionFlowRepository;

class RequisitionFlowService
{
     public function __construct(
          protected RequisitionFlowRepository $repository,
          protected RolePermissionGatewayInterface $rolePermissionGateway,
          protected RequisitionStepService $stepService,
          protected StepManagerFactory $stepManager,
     ) {}

     public function create(CreateRequisitionFlowDTO $data): Model
     {
          return $this->repository->create($data->toArray());
     }

     public function getByRequisition(int $requisitionId, ?array $relation = []): Collection
     {
          return $this->repository
               ->withDecider()
               ->with($relation)
               ->where('requisition_id', $requisitionId)
               ->get();
     }

     public function getFlowsFor(int $userId, array $roleIds = [])
     {
          $relations = [
               'requisition.user.colleague',
               'step.actions.actionType',
               'templateSteps',
               'template.steps.strategy',
               'requesterFiles'
          ];

          return $this->repository
               ->with($relations)
               ->whereActionNull()
               ->whereUserRoleDecider($userId, $roleIds)
               ->orderByDesc('created_at')
               ->paginate(10);
     }

     public function generateData($requisition): CreateRequisitionFlowDTO
     {
          $stepManager = $this->stepManager->make($requisition);
          $stepDecider = $stepManager->getFirstStep();

          if (is_null($stepDecider)) {
               throw ValidationException::withMessages(["approver" => "تایید کننده‌ای برای درخواست شما یافت نشد."]);
          }

          return new CreateRequisitionFlowDTO(
               $requisition->id,
               $requisition->user_id,
               $stepDecider->templateStep->id,
               $stepDecider->decider->deciderType,
               $stepDecider->decider->deciderId,
          );
     }

     public function findFlowBack(int $flowBackId): ?Model
     {
          return $this->repository->find($flowBackId);
     }

     public function getByRequisitionWithDetail(int $requisitionId, array $relations): Collection
     {
          return $this->repository
               ->where('requisition_id', $requisitionId)
               ->with($relations)
               ->get();
     }

     public function isUserInRequisition(int $requisitionId, int $userId, array $roleIds): bool
     {
          return $this->repository
               ->where('requisition_id', $requisitionId)
               ->whereUserRoleDecider($userId, $roleIds)
               ->exists();
     }

     public function isFlowForUser(int $flowId, int $userId, array $roleIds): bool
     {
          return $this->repository
               ->where('id', $flowId)
               ->whereUserRoleDecider($userId, $roleIds)
               ->exists();
     }

     public function goBackToLastFlow(Model $requisition): void
     {
          $lastFlow = $requisition->flows->last();
          $lastFlow->replicate(
               [
                    'requisition_action_id',
                    'note'
               ]
          )->save();
     }

     public function existsUserRequisition(int $requisitionId, int $userId, array $roleIds): bool
     {
          return $this->repository
               ->where('requisition_id', $requisitionId)
               ->whereUserRoleDecider($userId, $roleIds)
               ->exists();
     }

     public function getWorkflowForInbox(Model $requisition): WorkflowFileDTO
     {
          $relations = ['step.approver', 'action.actionType', 'templateStep', 'decider', 'files'];

          $flows = $this->getByRequisitionWithDetail($requisition->id, $relations);

          [$current, $previous] = $flows->partition(function ($flow) {
               return is_null($flow->requisition_action_id);
          });

          if ($current->isEmpty()) {
               return $this->generateWorkflowFileDto($previous, $current, $requisition->requesterFiles);
          }

          $steps = $this->findNextStep(
               $requisition->requisition_template_id,
               $current->first()
          );



          $steps->load('approver');

          return $this->generateWorkflowFileDto(
               $previous,
               $current,
               $requisition->requesterFiles,
               $steps
          );
     }

     public function getWorkflowForMyRequisition(Model $requisition): WorkflowDTO
     {
          $relations = ['step.approver', 'action.actionType', 'decider', 'templateStep', 'visibleFiles'];

          $flows = $this->getByRequisitionWithDetail($requisition->id, $relations);

          [$current, $previous] = $flows->partition(function ($flow) {
               return is_null($flow->requisition_action_id);
          });

          if ($current->isEmpty()) {
               return $this->generateWorkflowDto($previous, current: $current);
          }

          $steps = $this->findNextStep(
               $requisition->requisition_template_id,
               $current->first()
          );

          $steps->load('approver');

          return $this->generateWorkflowDto(
               $previous,
               $current,
               $steps
          );
     }


     public function getAllowedUsersForNextStep(int $templateId, int $templateStepId): Collection
     {
          $stepNavigator = $this->getStepNavigator($templateId);

          $step = $stepNavigator->getCurrentAfter($templateStepId);

          if (is_null($step) || !$step->isDynamic()) return collect();

          return $this->rolePermissionGateway->getUsersByRole($step->approver_id);
     }


     private function getStepNavigator(int $templateId): StepNavigator
     {
          return app(StepNavigator::class, ['templateId' => $templateId]);
     }

     private function generateWorkflowFileDto($previous, $current, $files, $next = null)
     {
          if (is_null($next)) {
               $next = collect();
          }

          return new WorkflowFileDTO(
               $previous,
               $current,
               $next,
               $files
          );
     }

     private function generateWorkflowDto($previous, $current, $next = null)
     {
          if (is_null($next)) {
               $next = collect();
          }

          return new WorkflowDTO(
               $previous,
               $current,
               $next,
          );
     }

     private function findNextStep(int $templateId, Model $flow): Collection
     {
          if ($flow->hasFlowBack()) {
               $flow = $flow->flowBack;
          }

          $stepManger = $this->getStepNavigator($templateId);

          return $stepManger->getAllAfter($flow->templateStep->id);
     }
}
