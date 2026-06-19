<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Modules\Requisition\Models\Requisition;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionFlow;
use Modules\Requisition\Service\Inbox\MyInboxService;
use Modules\Requisition\Http\Requests\MyInbox\FilterRequest;
use Modules\Requisition\Http\Requests\MyInbox\HistoryRequest;
use Modules\Requisition\Http\Resources\Inbox\HistoryResource;
use Modules\Requisition\Http\Resources\Inbox\MyInboxResource;
use Modules\Requisition\Http\Resources\Inbox\RequesterResource;
use Modules\Requisition\Http\Resources\Inbox\DetailInboxResource;
use Modules\Requisition\Http\Resources\Inbox\RelationTitleResource;
use Modules\Requisition\Http\Requests\MyInbox\UpdateReviewStateRequest;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;
use Modules\Requisition\Http\Resources\Inbox\Analytics\AnalyticsResource;

class MyInboxController extends BaseController
{
    public function __construct(
        protected MyInboxService $myInboxService,
        protected RequisitionFlowService $flowService,
    ) {}

    public function index(FilterRequest $request): JsonResponse
    {
        $flows = $this->myInboxService->search(
            $request->validated()
        );

        return $this->paginatedResource(
            MyInboxResource::collection($flows)
        );
    }

    public function show(Requisition $requisition): JsonResponse
    {
        Gate::authorize('myInboxDetail',  $requisition);

        $workflow = $this->flowService->getWorkflowForInbox($requisition);

        return $this->success(
            new DetailInboxResource($workflow),
        );
    }

    public function history(HistoryRequest $request)
    {

        $requisitions = $this->myInboxService->getHistory($request->validated());

        return $this->paginatedResource(
            HistoryResource::collection($requisitions)
        );
    }

    public function analytics()
    {
        $analytics = $this->myInboxService->getAnalytics();

        return $this->success(
            new AnalyticsResource($analytics)
        );
    }

    public function updateReviewState(RequisitionFlow $flow, UpdateReviewStateRequest $request)
    {
        Gate::authorize('decision',  $flow);

        $flow->update($request->validated());

        return $this->success(null, 'update successful');
    }

    public function indexDepartment()
    {

        $departments = $this->myInboxService->getDepartments();

        return $this->success(RelationTitleResource::collection($departments));
    }

    public function indexTemplate()
    {
        $templates = $this->myInboxService->getTemplates();

        return $this->success(RelationTitleResource::collection($templates));
    }

    public function indexRequester()
    {
        $requesters = $this->myInboxService->getRequesters();

        return $this->success(RequesterResource::collection($requesters));
    }

    public function indexActions()
    {
        $actions = $this->myInboxService->getActions();

        return $this->success(RelationTitleResource::collection($actions));
    }
}
