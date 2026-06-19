<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Requisition\Models\Requisition;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowDetailResource;

class RequisitionFlowController extends BaseController
{
    public function __construct(
        protected RequisitionFlowService $service
    ) {}

    public function steps(Requisition $requisition): JsonResponse
    {
        $relation = [
            'step.strategy',
            'action',
            'requisition'
        ];

        $flows = $this->service->getByRequisition(
            $requisition->id,
            $relation
        );

        return $this->success(
            FlowDetailResource::collection($flows)
        );
    }

}
