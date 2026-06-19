<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionStep;
use Modules\Requisition\Actions\RequisitionStep\DestroyAction;
use Modules\Requisition\Validators\RequisitionStep\DeletionInfo;
use Modules\Requisition\Http\Requests\RequisitionStep\UpdateRequest;
use Modules\Requisition\Service\RequisitionStep\RequisitionStepService;
use Modules\Requisition\Validators\RequisitionStep\DeletionInfoValidator;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionDetailResource;

class RequisitionStepController extends BaseController
{

    public function __construct(
        protected RequisitionStepService $service
    ) {}


    public function index()
    {
        $requisitionSteps = $this->service->getAll();

        return $this->success(
            StepDetailResource::collection($requisitionSteps)
        );
    }

    public function indexAction(RequisitionStep $step)
    {
        return $this->success(
            ActionDetailResource::collection($step->actions)
        );
    }

    public function update(UpdateRequest $request, RequisitionStep $step)
    {
        $step->update($request->validated());

        return $this->success(null, "update successful");
    }

    public function destroyInfo(RequisitionStep $step, DeletionInfoValidator $validator)
    {
        return $this->success(
            $validator->validate($step)
        );
    }

    public function destroy(RequisitionStep $step, DestroyAction $action)
    {
        $action->execute($step);
        
        return $this->success(null, 'delete successful');
    }
}
