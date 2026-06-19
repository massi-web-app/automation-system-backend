<?php

namespace Modules\Requisition\Repositories\Template;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionTemplateRepository extends AbstractRepository
{

    public const TABLE = 'requisition_templates';
    public const STEP_TABLE = 'requisition_steps';
    public const PIVOT_TABLE = 'requisition_template_steps';

    public function __construct(RequisitionTemplate $model)
    {
        parent::__construct($model);
    }

    public function active(): static
    {
        $this->query->where('is_active', true);
        return $this;
    }

    public function inactive(): static
    {
        $this->query->where('is_active', false);
        return $this;
    }

    public function stepJoin(): static
    {
        $this->query->join(
            static::PIVOT_TABLE,
            static::TABLE . '.id',
            '=',
            static::PIVOT_TABLE . '.requisition_template_id'
        )
            ->join(
                static::STEP_TABLE,
                static::STEP_TABLE . '.id',
                '=',
                static::PIVOT_TABLE . '.requisition_step_id'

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

    public function whereOnMain(string $column, mixed $value): static
    {
        $this->query->where(static::TABLE . ".$column", $value);
        return $this;
    }
}
