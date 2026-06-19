<?php

namespace Modules\Requisition\Repositories\Requisition;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Enums\RequisitionStatusEnum;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionRepository extends AbstractRepository
{

    public function __construct(Requisition $model)
    {
        parent::__construct($model);
    }

    public function whereIsNotClosedStatus(): static
    {
        $this->query->whereNotIn(
            'status',
            [RequisitionStatusEnum::Approved, RequisitionStatusEnum::Rejected]
        );
        return $this;
    }

    public function whereInvolve(Model $user): static
    {
        $this->query->where(
            function ($query) use ($user) {
                $query->whereHas(
                    'flows',
                    fn($flowQuery) => $flowQuery->userRoleDecider($user->id, $user->role_ids)
                )
                    ->orWhere('user_id', $user->id);
            }
        );

        return $this;
    }

    public function filterRequestNumber(string $content)
    {
        $this->query->whereLike('request_number', "%{$content}%");

        return $this;
    }

    public function whereDepartment(int $departmentId): static
    {
        $this->query->where('department_id', $departmentId);

        return $this;
    }

    public function whereUser(int $userId)
    {
        $this->query->where('user_id', $userId);
        return $this;
    }

    public function filter(array $filters): static
    {
        $this->query->filter($filters);
        return $this;
    }

    public function withWhereHasInboxFlow(): static
    {
        $this->query->withWhereHas('flows', function ($query) {
            $query->whereNotNull('requisition_action_id')
                ->where('decider_type', 'user')
                ->where('decider_id', Auth::id());
        });

        return $this;
    }

    public function hasFlowHistoryFor(int $userId): static
    {
        $this->query->whereHas(
            'flows',
            function ($query) use ($userId) {
                $query->actioned()
                    ->userDecider($userId);
            }
        );

        return $this;
    }

    public function addActionTitleForAuth(): static
    {
        $this->query->addSelect([
            'login_action_title' => DB::table('requisition_flows')
                ->select('title')
                ->whereColumn('requisition_id', 'requisitions.id')
                ->latest()
        ]);
        return $this;
    }

    public function addSelectStatus(): static
    {
        $this->query
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) AS draft_count"))
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_count"))
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count"))
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count"))
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) AS returned_count"))
            ->addSelect(DB::raw("SUM(CASE WHEN status = 'terminate' THEN 1 ELSE 0 END) AS terminate_count"));

        return $this;
    }

    public function groupByStatus(): static
    {
        $this->query
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status');

        return $this;
    }
}
