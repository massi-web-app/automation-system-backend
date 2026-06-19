<?php

namespace Modules\SimCharge\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Traits\ApiResponse;
use Modules\SimCharge\Services\SimChargeService;
use Modules\SimCharge\Actions\SimCharge\CreateAction;
use Modules\SimCharge\Actions\SimCharge\UpdateAction;
use Modules\SimCharge\Actions\SimCharge\DestroyAction;
use Modules\SimCharge\Actions\SimCharge\AnalyticsAction;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Modules\SimCharge\Http\Requests\SimCharge\StoreRequest;
use Modules\SimCharge\Http\Resources\Report\ReportResource;
use Modules\SimCharge\Http\Requests\SimCharge\FilterRequest;
use Modules\SimCharge\Http\Requests\SimCharge\UpdateRequest;
use Modules\SimCharge\Http\Resources\SimCharge\AnalyticsResource;
use Modules\SimCharge\Http\Resources\SimCharge\SimChargeResource;

class SimChargeController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    public function __construct(
        protected SimChargeService $service,
    ) {}

    public function index(FilterRequest $request): JsonResponse
    {
        $this->authorize('viewAny', [SimCharge::class]);

        $result = $this->service->paginateWithFilter($request->safe());

        return $this->paginatedResourceWithExtra(
            SimChargeResource::collection($result->simCharges),
            ['total_amount' => $result->totalAmount]
        );
    }

    public function store(StoreRequest $request, CreateAction $action): JsonResponse
    {
        $this->authorize('create', [SimCharge::class]);

        $simCharge = $action->execute($request->validated());

        return $this->success(
            new SimChargeResource($simCharge)
        );
    }

    public function show(SimCharge $simCharge): JsonResponse
    {
        $this->authorize('view', $simCharge);

        return $this->success(
            new SimChargeResource($simCharge->load('createdBy'))
        );
    }

    public function update(UpdateRequest $request, SimCharge $simCharge, UpdateAction $action): JsonResponse
    {
        $this->authorize('update', $simCharge);

        $simCharge = $action->execute($simCharge, $request->validated());

        return $this->success(
            new SimChargeResource($simCharge->load('createdBy'))
        );
    }

    public function reports(SimCharge $simCharge): JsonResponse
    {
        $reports = $simCharge
            ->reports()
            ->with(['reportedBy', 'chargeRequisition.requestedBy', 'chargeRequisition.target'])
            ->get();

        return $this->success(
            ReportResource::collection($reports)
        );
    }

    public function destroy(SimCharge $simCharge, DestroyAction $action)
    {
        $this->authorize('delete', $simCharge);

        $action->execute($simCharge);

        return $this->success(null, "delete successful");
    }

    public function analytics(AnalyticsAction $action)
    {
        $this->authorize('analytics', [SimCharge::class]);

        $simCharges = $action->execute();

        return $this->success(AnalyticsResource::collection($simCharges));
    }
}
