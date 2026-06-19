<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\DTOs\ApplyActionDTO;
use Modules\Requisition\Models\RequisitionFlow;
use Modules\Requisition\Http\Requests\Decision\ApplyActionRequest;
use Modules\Requisition\Service\RequisitionStep\RequisitionStepService;
use Modules\Requisition\Service\RequisitionAction\RequisitionActionService;

class DecisionController extends BaseController
{
    public function __construct(
        protected RequisitionStepService $stepService,
        protected RequisitionActionService $actionService,
    ) {}


    public function applyAction(ApplyActionRequest $request, RequisitionFlow $openFlow): JsonResponse
    {
        Gate::authorize('decision',  $openFlow);

        DB::beginTransaction();

        $openFlow->loadMissing('requisition', 'templateStep.step', 'templateStep.template');

        $data = new ApplyActionDTO(
            $openFlow,
            $request->validated()
        );

        $actionApplyService = $this->actionService->getCodeService($request->getActionId());

        $actionApplyService->validate($data);
        $actionApplyService->execute($data);

        $openFlow->update($request->getUpdateData());

        DB::commit();

        return $this->success(
            null,
            'apply action for request success',
        );
    }
}
