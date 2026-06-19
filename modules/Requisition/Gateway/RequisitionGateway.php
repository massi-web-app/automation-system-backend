<?php

namespace Modules\Requisition\Gateway;

use Illuminate\Support\Collection;
use Modules\Core\Interfaces\Requisition\RequisitionGatewayInterface;
use Modules\Requisition\Repositories\Requisition\RequisitionRepository;
use Modules\Requisition\Repositories\RequisitionFlow\RequisitionFlowRepository;

class RequisitionGateway implements RequisitionGatewayInterface
{

    public function __construct(
        protected RequisitionRepository $requisitionRepository,
        protected RequisitionFlowRepository $flowRepository,
    ) {}

    public function existsRequisitionForDepartment(int $departmentId): bool
    {
        return $this->requisitionRepository
            ->whereDepartment($departmentId)
            ->exists();
    }

    public function requisitionAnalyticsFor(int $userId): Collection
    {
        return $this->requisitionRepository
            ->whereUser($userId)
            ->groupByStatus()
            ->get();
    }

    public function flowAnalyticsFor(int $userId, array $roleIds): Collection
    {
        return $this->flowRepository
            ->whereUserRoleDecider($userId, $roleIds)
            ->groupByAction()
            ->with('action')
            ->get();
    }
}
