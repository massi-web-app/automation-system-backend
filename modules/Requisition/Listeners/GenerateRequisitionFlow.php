<?php

namespace Modules\Requisition\Listeners;

use Modules\Core\Events\RequisitionCreatedEvent;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class GenerateRequisitionFlow
{
    public function __construct(
        protected RequisitionFlowService $flowService,
    ) {}

    public function handle(RequisitionCreatedEvent $event): void
    {
        $requisition = $event->requisition;

        $data = $this->flowService->generateData($requisition);

        $this->flowService->create($data);
    }
}
