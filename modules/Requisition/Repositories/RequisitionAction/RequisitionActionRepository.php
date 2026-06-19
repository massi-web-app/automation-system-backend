<?php

namespace Modules\Requisition\Repositories\RequisitionAction;

use Modules\Requisition\Models\RequisitionAction;
use Modules\Requisition\Filters\RequisitionActionFilter;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionActionRepository extends AbstractRepository
{

    public function __construct(
        protected RequisitionActionFilter $actionFilter,
        RequisitionAction $model
    ) {
        parent::__construct($model);
    }

    public function filter(array $data): static
    {
        $this->actionFilter->apply($this->query, $data);
        return $this;
    }


    public function whereActionType($actionTypeId)
    {
        $this->query->where('action_type_id', $actionTypeId);
        return $this;
    }

    public function whereHasTemplateAndStep($templateId, $stepId)
    {
        $this->query->whereHas(
            'stepActions',
            function ($query) use ($templateId, $stepId) {
                $query->where('requisition_step_id', $stepId)
                    ->where('requisition_template_id', $templateId);
            }
        );

        return $this;
    }

    public function hasTerminateType(): static
    {
        $this->query->whereHas('actionType', function ($query) {
            $query->where('code', 'terminate');
        });
        return $this;
    }
}
