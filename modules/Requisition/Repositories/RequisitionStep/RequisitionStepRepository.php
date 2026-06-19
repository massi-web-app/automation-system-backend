<?php

namespace Modules\Requisition\Repositories\RequisitionStep;

use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Repositories\AbstractRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RequisitionStepRepository extends AbstractRepository
{

    public const TABLE = 'requisition_steps';
    public const TEMPLATE_TABLE = 'requisition_templates';
    public const PIVOT_TABLE = 'requisition_template_steps';

    public function __construct(RequisitionStep $model)
    {
        parent::__construct($model);
    }

    public function withApprover(): static
    {
        $this->query->withApprover();
        return $this;
    }

    public function filterByTemplateId(int $templateId)
    {
        $this->query->whereHas(
            'templates',
            fn(Builder $query) => $query->where(
                static::TEMPLATE_TABLE . '.id',
                $templateId
            )
        );

        return $this;
    }

    public function templateJoin(): static
    {
        $this->query->join(
            static::PIVOT_TABLE,
            static::TABLE . '.id',
            '=',
            static::PIVOT_TABLE . '.requisition_step_id'
        )
            ->join(
                static::TEMPLATE_TABLE,
                static::TEMPLATE_TABLE . '.id',
                '=',
                static::PIVOT_TABLE . '.requisition_template_id'

            );
        return $this;
    }

    public function orderByPivot(string $column, string $direction = 'asc'): static
    {
        $this->query->orderBy(static::PIVOT_TABLE . ".$column", $direction);
        return $this;
    }

    public function wherePivot(string $column, mixed $value): static
    {
        $this->query->where(static::PIVOT_TABLE . ".$column", $value);
        return $this;
    }

    public function whereTemplateId(mixed $value): static
    {
        $this->query->where(
            static::PIVOT_TABLE . ".requisition_template_id",
            $value
        );
        return $this;
    }

    public function whereOnMain(string $column, mixed $value): static
    {
        $this->query->where(static::TABLE . ".$column", $value);
        return $this;
    }

    public function selectWithStepOrder(): static
    {
        $this->query->select([
            static::TABLE . ".*",
            static::PIVOT_TABLE . ".step_order",
        ]);
        return $this;
    }

    public function whereInStep(array|Collection $ids)
    {
        $this->query->whereIn('id', $ids);
        return $this;
    }

    public function withStrategy(): static
    {
        $this->query->with('strategy');
        return $this;
    }

    public function whereStrategy($strategyId): static
    {
        $this->query->where('assignment_strategy_id', $strategyId);
        return $this;
    }

    public function whereApprover($approverId, $approverType): static
    {
        $this->query
            ->where('approver_id', $approverId)
            ->where('approver_type', $approverType);

        return $this;
    }
}
