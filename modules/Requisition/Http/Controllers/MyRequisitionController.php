<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Modules\Core\Controllers\BaseController;
use Modules\Core\Events\RequisitionCreatedEvent;
use Modules\Requisition\Http\Requests\MyRequisition\FilterRequest;
use Modules\Requisition\Http\Requests\MyRequisition\StoreRequest;
use Modules\Requisition\Http\Requests\MyRequisition\UpdateRequest;
use Modules\Requisition\Http\Resources\Requisition\MyRequisitionResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionDetailResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionWithTemplateResource;
use Modules\Requisition\Http\Resources\RequisitionType\RequisitionTypesResource;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Service\Requisition\MyRequisitionService;
use Modules\Requisition\Service\RequisitionType\RequisitionTypeService;

class MyRequisitionController extends BaseController
{
    public function __construct(
        protected MyRequisitionService $service,
    ) {}

    public function index(FilterRequest $request): JsonResponse
    {
        $requisitions = $this->service->getAll($request->validated());

        return $this->success(
            MyRequisitionResource::collection($requisitions)
        );
    }

    public function store(StoreRequest $request): JsonResponse
    {

        DB::beginTransaction();

        $requisition = $this->service->create(
            $request->validated()
        );

        RequisitionCreatedEvent::dispatch($requisition);

        DB::commit();

        return $this->success(
            new RequisitionWithTemplateResource($requisition),
            'create requisition success',
            201
        );
    }

    public function update(UpdateRequest $request, Requisition $requisition): JsonResponse
    {
        Gate::authorize('update',  $requisition);

        $this->service->update($requisition, $request->validated());

        return $this->success(
            new RequisitionDetailResource($requisition),
            'update requisition successful'
        );
    }

    public function destroy(Requisition $requisition)
    {
        Gate::authorize('delete',  $requisition);

        if ($requisition->isNotDraft()) {
            throw ValidationException::withMessages([
                "my-requisition" => "درخواست در "
            ]);
        }

        $requisition->forceDelete();
        $requisition->flows()->forceDelete();

        $this->success(null, 'delete successful');
    }

    public function templates(RequisitionTypeService $requisitionTypeService)
    {
        $types = $requisitionTypeService->getByAccessibleTemplate();

        return $this->success(RequisitionTypesResource::collection($types));
    }
}
