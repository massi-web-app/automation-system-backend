<?php

namespace Modules\Requisition\Repositories\RequisitionFlow;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Requisition\DTOs\StepDeciderDTO;
use Modules\Requisition\Models\RequisitionFlow;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionFlowRepository extends AbstractRepository
{

    public function __construct(RequisitionFlow $model)
    {
        parent::__construct($model);
    }

    public function withDecider(): static
    {
        $this->query->withDecider();
        return $this;
    }

    public function whereActionNull(): static
    {
        $this->query->whereNull('requisition_action_id');
        return $this;
    }

    public function whereActionNotNull(): static
    {
        $this->query->whereNotNull('requisition_action_id');
        return $this;
    }

    public function whereUserRoleDecider(int $userId, array $roleIds): static
    {
        $this->query->userRoleDecider($userId, $roleIds);
        return $this;
    }

    public function whereRequisition(int $requisitionId): static
    {
        $this->query->where('requisition_id', $requisitionId);
        return $this;
    }

    public function filter(array $filters): static
    {
        $this->query->filter($filters);
        return $this;
    }

    public function whereInRequisition(array|Collection $ids)
    {
        $this->query->whereIn('requisition_id', $ids);
        return $this;
    }

    public function whereUserDecider(int $userId)
    {
        $this->query->where('decider_type', 'user')
            ->where('decider_id', $userId);

        return $this;
    }

    public function groupByAction()
    {
        $this->query
            ->select('requisition_action_id', DB::raw('COUNT(*) as total'))
            ->groupBy('requisition_action_id');

        return $this;
    }

    public function createFromStepDecider(int $requisitionId, StepDeciderDTO $stepDecider, ?int $userId = null): Model
    {
        $userId = $userId ?? $stepDecider->decider->deciderId;

        return $this->model->create([
            'requisition_id' => $requisitionId,
            'template_step_id' => $stepDecider->templateStep->id,
            'decider_type' => $stepDecider->decider->deciderType,
            'decider_id' => $userId,
        ]);
    }
}
