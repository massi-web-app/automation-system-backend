<?php

namespace Modules\Product\Http\Controllers\Unit;

use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Requests\ProductUnitRequests\StoreUnitRequest;
use Modules\Product\Http\Requests\ProductUnitRequests\UpdateUnitRequest;
use Modules\Product\Http\Resources\UnitResource;
use Modules\Product\Models\Unit;
use Modules\Product\Services\ProductUnitService\ProductUnitService;
use Throwable;

class UnitController extends BaseController
{
    public function __construct(protected ProductUnitService $productUnitService)
    {
    }

    public function list(): JsonResponse
    {
        $listUnits = $this->productUnitService->list();

        return $this->success(UnitResource::collection($listUnits), 'list of units');
    }

    public function store(StoreUnitRequest $storeProductUnitRequest): JsonResponse
    {
        try {
            $dataUnitValidated = $storeProductUnitRequest->validated();


            $this->productUnitService->store($dataUnitValidated);

            return $this->success('', 'created unit successfully', 201);

        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }

    }


    public function update(Unit $unit, UpdateUnitRequest $storeProductUnitRequest): JsonResponse
    {
        try {
            $dataUnitValidated = $storeProductUnitRequest->validated();

            $this->productUnitService->update($unit, $dataUnitValidated);

            return $this->success('', 'updated unit successfully');

        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }

    }

}
