<?php

namespace Modules\Requisition\Repositories\RequisitionStepAction;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\Requisition\Filters\RequisitionStepActionFilter;
use Modules\Requisition\Models\RequisitionStepAction;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionStepActionRepository extends AbstractRepository
{

    public function __construct(
        protected RequisitionStepActionFilter $stepActionFilter,
        RequisitionStepAction $model,
    ) {
        parent::__construct($model);
    }

    public function filter(array $data): static
    {
        $this->stepActionFilter->apply($this->query, $data);
        return $this;
    }

    public function whereWithArray(array $data)
    {
        $this->query->where($data);
        return $this;
    }

    public function destroyFromIds(array|Collection $ids): bool
    {
        return $this->model->destroy($ids);
    }

    public function bulkInsert(array $data)
    {
        return $this->model->insert($data);
    }
}
