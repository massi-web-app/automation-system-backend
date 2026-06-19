<?php

namespace Modules\SimCharge\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\SimCharge\Traits\ApiResponse;
use Illuminate\Validation\ValidationException;
use Modules\SimCharge\Models\SimChargeRequisition;
use Modules\SimCharge\Services\MySimChargeService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Modules\SimCharge\Actions\MySimCharge\ReportCreateAction;
use Modules\SimCharge\Http\Requests\MySimCharge\StoreRequest;
use Modules\SimCharge\Http\Requests\MySimCharge\FilterRequest;
use Modules\SimCharge\Http\Requests\MySimCharge\ReportRequest;
use Modules\SimCharge\Actions\MySimCharge\RechargeRequestAction;
use Modules\SimCharge\Http\Resources\Requisition\MyReqBaseResource;
use Modules\SimCharge\Http\Resources\Assign\SimChargeAssignResource;
use Modules\SimCharge\Http\Resources\SimCharge\SimChargeSummaryResource;

class MySimChargeController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    public function __construct(
        private MySimChargeService $service,
    ) {}

    public function index(FilterRequest $request)
    {
        $resultDto = $this->service->paginateRequisition($request->safe());

        return $this->paginatedResourceWithExtra(
            MyReqBaseResource::collection($resultDto->chargeRequisitions),
            ['total_assigned_amount' => $resultDto->assignedAmount]
        );
    }

    public function show(SimChargeRequisition $chargeReg)
    {
        $this->authorize('view', $chargeReg);

        return $this->success(
            SimChargeSummaryResource::collection($chargeReg->simCharges->load(['operator', 'reports.reportedBy']))
        );
    }

    public function store(StoreRequest $request, RechargeRequestAction $action): JsonResponse
    {
        $this->authorize(
            'recharge',
            [SimChargeRequisition::class, $request->validated('target_kind')]
        );

        $result = $action->execute($request->safe());

        if ($result->simCharges->isEmpty()) {
            $this->throwValidationError('sim_charge', 'مقدار شارژ مورد نظر در سیستم موجود نیست');
        }

        return $this->success(new SimChargeAssignResource($result));
    }

    public function report(ReportRequest $request, ReportCreateAction $action)
    {
        $this->authorize(
            'report',
            [SimChargeRequisition::class, $request->validated('sim_charge_id')]
        );

        $action->execute($request->safe());

        return $this->success(null, 'create report success');
    }


    private function throwValidationError(string $key, string $message)
    {
        throw ValidationException::withMessages([
            $key => $message
        ]);
    }
}
