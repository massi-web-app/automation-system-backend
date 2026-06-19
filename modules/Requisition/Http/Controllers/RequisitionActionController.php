<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionAction;
use Modules\Requisition\Http\Requests\Action\UpdateRequest;
use Modules\Requisition\Service\RequisitionAction\RequisitionActionService;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionDetailResource;

class RequisitionActionController extends BaseController
{

     public function __construct(
          protected RequisitionActionService $service
     ) {}

     public function index(Request $request): JsonResponse
     {
          $actions = $this->service->getWithFilter($request->query());

          return $this->success(
               ActionDetailResource::collection($actions)
          );
     }

     public function update(UpdateRequest $request, RequisitionAction $action)
     {
          $action->update($request->validated());

          return $this->success(
               null,
               'update successful'
          );
     }
}
