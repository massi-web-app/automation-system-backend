<?php

namespace Modules\Requisition\Service\Requisition;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Requisition\Repositories\Requisition\RequisitionRepository;
use Modules\Requisition\Contracts\Requisition\RequisitionService as RequisitionServiceInterface;

class RequisitionService implements RequisitionServiceInterface
{
    public function __construct(
        protected RequisitionRepository $repository
    ) {}

    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->orderByDesc('created_at')->paginate(10);
    }

    public function getInvolveFor(Model $user, string $filter): Collection
    {
        return $this->repository
            ->whereIsNotClosedStatus()
            ->whereInvolve($user)
            ->filterRequestNumber($filter)
            ->with('user.colleague')
            ->get();
    }

    public function getAllowedFlowBackFor(Model $requisition): Collection
    {
        $flows = $requisition->flows;

        $flows = $flows->keyBy('template_step_id');

        return $flows->whereNotNull('requisition_action_id');
    }

    public function existsUserRequisition(int $requisitionId, int $userId): bool
    {
        return $this->repository
            ->where('id', $requisitionId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function getWithFilter(array $filters): LengthAwarePaginator
    {
        $relations = [
            'user',
            'department',
            'latestTemplateStep.step.approver',
            'latestTemplateStep.template',
        ];

        return $this->repository
            ->filter($filters)
            ->with($relations)
            ->latest()
            ->paginate(10);
    }
}
