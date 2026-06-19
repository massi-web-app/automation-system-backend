<?php

namespace Modules\Requisition\Service\TemplateStep;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Repositories\RequisitionTemplateStep\RequisitionTemplateStepRepository;

class RequisitionTemplateStepService
{
    public function __construct(
        protected RequisitionTemplateStepRepository $repository
    ) {}

    public function find(int $templateId, int $stepId)
    {
        return $this->repository->where('requisition_template_id', $templateId)
            ->where('requisition_step_id', $stepId)
            ->first();
    }
}
