<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Factories\AssignmentStrategy\StrategyFactory;
use Modules\Requisition\Http\Resources\AssignmentStrategy\ApproverListResource;
use Modules\Requisition\Service\AssignmentStrategy\AssignmentStrategyService;
use Modules\Requisition\Http\Resources\AssignmentStrategy\AssignmentDetailResource;
use Modules\Requisition\Models\AssignmentStrategy;

class AssignmentStrategyController extends BaseController
{
    public function __construct(
        protected AssignmentStrategyService $service
    ) {}

    public function index()
    {
        $strategies = $this->service->getAll();

        return $this->success(
            AssignmentDetailResource::collection($strategies)
        );
    }

    public function indexApprover(Request $request, AssignmentStrategy $strategy)
    {
        $factory = StrategyFactory::resolve($strategy->code);

        $approverService = $factory->createApprover();

        $approvers = $approverService->getValidApprovers();

        return $this->success(
            ApproverListResource::collection($approvers)
        );
    }
}
