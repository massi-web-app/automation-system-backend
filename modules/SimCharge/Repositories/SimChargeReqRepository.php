<?php

namespace Modules\SimCharge\Repositories;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Modules\SimCharge\Models\SimChargeRequisition;

class SimChargeReqRepository extends AbstractRepository
{

    public function __construct(SimChargeRequisition $requisition)
    {
        parent::__construct($requisition);
    }

    public function whereOperator(int $id): static
    {
        $this->query->where('operator_id', $id);
        return $this;
    }

    public function whereRequestedBy(int $id): static
    {
        $this->query->where('requested_by', $id);
        return $this;
    }

    public function whereRequestedAmount(int $amount): static
    {
        $this->query->where('requested_amount', $amount);
        return $this;
    }

    public function whereTargetKind(string $type): static
    {
        $this->query->where('target_kind', $type);
        return $this;
    }

    public function whereTargetType(string $type): static
    {
        $this->query->where('target_type', $type);
        return $this;
    }

    public function whereTargetId(int $id): static
    {
        $this->query->where('target_id', $id);
        return $this;
    }

    public function whereStartDate(Carbon $startDate): static
    {
        $this->query->whereDate('created_at', '>=', $startDate);
        return $this;
    }

    public function whereEndDate(Carbon $endDate): static
    {
        $this->query->whereDate('created_at', '<=', $endDate);
        return $this;
    }

    public function whereAssignUser(int $userId): static
    {
        $this->query->where('target_type', 'user')
            ->where('target_id', $userId);
        return $this;
    }

    public function whereRelatedToUser(int $userId)
    {
        $this->query->where(
            fn($query) => $query
                ->where('requested_by', $userId)
                ->orWhere(fn($query2) => $query2->userTarget($userId))
        );

        return $this;
    }

    public function whereTargetDepartment(int $departmentId)
    {
        $this->query->where(
            fn($query) => $query
                ->where('target_type', 'department')
                ->where('target_id', $departmentId)
        );

        return $this;
    }

    public function delete(?SimChargeRequisition $chargeRequisition = null): bool
    {
        return is_null($chargeRequisition) ?
            $this->query->delete() :
            $chargeRequisition->delete();
    }

    public function groupByTargetKind(): static
    {
        $this->query
            ->select('target_kind', DB::raw('COUNT(*) as total'))
            ->groupBy('target_kind');

        return $this;
    }

    public function addSumAssignedAmount(): static
    {
        $this->query->addSelect(DB::raw("SUM(assigned_amount) as assigned_amount"));
        return $this;
    }

    public function addCount(): static
    {
        $this->query->addSelect(DB::raw("COUNT(*) as total"));
        return $this;
    }
}
