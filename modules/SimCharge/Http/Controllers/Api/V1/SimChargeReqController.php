<?php

namespace Modules\SimCharge\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\SimCharge\Traits\ApiResponse;
use Modules\SimCharge\Models\SimChargeRequisition;
use Modules\SimCharge\Services\SimChargeReqService;
use Modules\SimCharge\Http\Requests\SimChargeReg\FilterRequest;
use Modules\SimCharge\Http\Resources\SimCharge\SimChargeResource;
use Modules\SimCharge\Http\Resources\Requisition\RequisitionResource;

class SimChargeReqController extends Controller
{
    use ApiResponse;

    public function __construct(
        private SimChargeReqService $service,
    ) {}

    public function index(FilterRequest $request): JsonResponse
    {
        $resultDto = $this->service->paginateWithFilter($request->safe());

        return $this->paginatedResourceWithExtra(
            RequisitionResource::collection($resultDto->chargeRequisitions),
            ['total_assigned_amount' => $resultDto->assignedAmount]
        );
    }

    public function show(SimChargeRequisition $chargeReg): JsonResponse
    {
        return $this->success(
            SimChargeResource::collection($chargeReg->simCharges->load(['operator', 'createdBy']))
        );
    }
}
