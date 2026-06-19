<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Actions\Requisition\TerminateAction;
use Modules\Requisition\Contracts\Requisition\RequisitionService;
use Modules\Requisition\Http\Requests\Requisition\FilterRequest;
use Modules\Requisition\Http\Resources\Requisition\RequisitionDetailResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionInvolveResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionWorkflowResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowBackResource;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class RequisitionController extends BaseController
{
    use AuthorizesRequests;

    public function __construct(
        protected RequisitionService $service,
        protected RequisitionFlowService $flowService,
    ) {}

    public function index(FilterRequest $request)
    {

        $this->authorize('index', Requisition::class);

        $requisitions = $this->service->getWithFilter($request->validated());

        return $this->paginatedResource(
            RequisitionDetailResource::collection($requisitions)
        );
    }

    public function show(Requisition $requisition): JsonResponse
    {
        $this->authorize('view',  $requisition);

        return $this->success(
            new RequisitionDetailResource($requisition)
        );
    }

    public function workflow(Requisition $requisition): JsonResponse
    {
        $this->authorize('workflow',  $requisition);

        $workflow = $this->flowService->getWorkflowForMyRequisition($requisition);

        return $this->success(
            new RequisitionWorkflowResource($workflow),
        );
    }

    public function flowBack(Requisition $requisition): JsonResponse
    {
        $this->authorize('viewFlowBack',  $requisition);

        $flows = $this->service->getAllowedFlowBackFor($requisition);

        return $this->success(
            FlowBackResource::collection($flows->load(['decider', 'step']))
        );
    }

    public function involve(Request $request)
    {
        $user = Auth::user();

        $requisitions = $this->service->getInvolveFor(
            $user,
            $request->query('s',  '')
        );

        return $this->success(
            RequisitionInvolveResource::collection($requisitions)
        );
    }

    public function terminate(Requisition $openRequisition, TerminateAction $action)
    {
        $this->authorize('index', Requisition::class);

        $action->execute($openRequisition);

        return $this->success(null, 'terminate requisition success');
    }
}
