<?php

namespace Modules\Requisition\Listeners;

use Modules\Requisition\Repositories\Requisition\RequisitionRepository;
use Modules\Requisition\Repositories\RequisitionFlow\RequisitionFlowRepository;

class DeleteUserRelated
{

    public function __construct(
        private RequisitionRepository $requisitionRepo,
        private RequisitionFlowRepository $flowRepo,
    ) {}

    public function handle($event)
    {
        $requisitionIds = $this->deleteAndGetRequisitionIds($event->userId);
        $this->flowRepo->whereInRequisition($requisitionIds)->destroy();
    }

    private function deleteAndGetRequisitionIds($userId)
    {
        $ids = $this->requisitionRepo->whereUser($userId)->pluck('id');
        $this->requisitionRepo->whereUser($userId)->destroy();

        return $ids;
    }
}
