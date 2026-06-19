<?php

declare(strict_types=1);

namespace Modules\Requisition\Http\Controllers;

use Throwable;
use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionType;
use Modules\Requisition\Actions\RequisitionType\DestroyAction;
use Modules\Requisition\Service\RequisitionType\RequisitionTypeService;
use Modules\Requisition\Http\Resources\RequisitionType\RequisitionTypesResource;
use Modules\Requisition\Http\Requests\RequisitionTypes\UpdateRequisitionTypesRequest;
use Modules\Requisition\Http\Requests\RequisitionTypes\StoreNewRequisitionTypesRequest;

final class RequisitionTypeController extends BaseController
{

    public function __construct(
        protected RequisitionTypeService $requisitionTypeService
    ) {}


    public function list()
    {
        try {
            $listRequestTypes = $this->requisitionTypeService->list();

            return $this->success(RequisitionTypesResource::collection($listRequestTypes), 'requisition types list');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }


    public function store(StoreNewRequisitionTypesRequest $request): JsonResponse
    {
        try {
            $dataValidated = $request->validated();

            $this->requisitionTypeService->create($dataValidated);

            return $this->success('', 'have been created new request types', 201);
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }


    public function update(RequisitionType $requisitionType, UpdateRequisitionTypesRequest $request): JsonResponse
    {
        try {
            $dataUpdateValidated = $request->validated();

            $this->requisitionTypeService->update($requisitionType, $dataUpdateValidated);

            return $this->success('', 'have been updated request types', 200);
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function indexWithTemplate()
    {
        $types = $this->requisitionTypeService->getWithTemplate();

        return $this->success(RequisitionTypesResource::collection($types));
    }

    public function destroy(RequisitionType $requisitionType, DestroyAction $action)
    {

        $action->execute($requisitionType);

        return $this->success(null, 'delete successful');
    }
}
