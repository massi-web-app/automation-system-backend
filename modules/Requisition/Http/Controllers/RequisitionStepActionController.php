<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionStepAction;
use Modules\Requisition\Http\Requests\RequisitionStepAction\SyncRequest;
use Modules\Requisition\Http\Requests\RequisitionStepAction\StoreRequest;
use Modules\Requisition\Http\Requests\RequisitionStepAction\AttachRequest;
use Modules\Requisition\Http\Requests\RequisitionStepAction\UpdateRequest;
use Modules\Requisition\Service\RequisitionAction\RequisitionActionService;
use Modules\Requisition\Service\RequisitionStepAction\RequisitionStepActionService;
use Modules\Requisition\Http\Resources\RequisitionStepAction\StepActionDetailResource;

class RequisitionStepActionController extends BaseController
{

     public function __construct(
          protected RequisitionStepActionService $service,
          protected RequisitionActionService $actionService
     ) {}

     public function store(StoreRequest $request): JsonResponse
     {
          DB::beginTransaction();

          $action = $this->actionService->create(
               $request->actionData()
          );

          $stepAction = $action->stepActions()
               ->create($request->stepActionData())
               ->load(['requisitionAction', 'requisitionStep', 'requisitionTemplate']);

          DB::commit();

          return $this->success(
               new StepActionDetailResource($stepAction),
               'create requisition step action success',
               201
          );
     }

     public function index(Request $request): JsonResponse
     {

          $stepActions = $this->service->getWithFilter($request->query());

          return $this->success(
               StepActionDetailResource::collection($stepActions),
               'create requisition step action success',
               code: 201
          );
     }

     public function attach(AttachRequest $request): JsonResponse
     {
          $stepAction = $this->service->create($request->validated());

          return $this->success(
               new StepActionDetailResource($stepAction),
               'attach requisition step action success'
          );
     }

     public function detach(RequisitionStepAction $stepAction): JsonResponse
     {
          $stepAction->delete();

          return $this->success(
               null,
               'detach requisition step action success'
          );
     }

     public function update(RequisitionStepAction $stepAction, UpdateRequest $request): JsonResponse
     {
          $stepAction->update($request->validated());

          return $this->success(
               null,
               'update requisition step action success'
          );
     }

     public function sync(SyncRequest $request)
     {
          $this->service->syncFromStep(
               $request->safe()->except('action_ids'),
               $request->validated('action_ids'),
          );

          return $this->success(null, 'sync successful');
     }
}
