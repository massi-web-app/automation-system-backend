<?php

namespace Modules\SimCharge\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ValidatedInput;
use Modules\SimCharge\DTOs\RequisitionResultDTO;
use Modules\SimCharge\Filters\SimChargeReqFilter;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\SimCharge\Repositories\SimChargeReqRepository;

class MySimChargeService
{
    public function __construct(
        protected SimChargeReqRepository $repository,
    ) {}

    public function paginateRequisition(ValidatedInput $data): RequisitionResultDTO
    {
        $dateFilter = $this->prepareDateFilter($data->start_date, $data->end_date);

        $data = $data->merge($dateFilter);

        $filterClass = new SimChargeReqFilter($data->toArray());

        $baseQuery = $this->repository
            ->whereRelatedToUser(Auth::id())
            ->filter($filterClass);

        $totalAssignedAmount = $baseQuery->sum('assigned_amount');
        
        $chargeRequisitions = $baseQuery
            ->with(['target', 'operator', 'requestedBy'])
            ->latest()
            ->paginate(10);


        return new RequisitionResultDTO($chargeRequisitions,  $totalAssignedAmount);
    }

    private function prepareDateFilter(?int $startDate, ?int $endDate): array
    {
        $result = collect();

        if (!is_null($startDate)) {
            $result->put('start_date', $this->convertDateToCarbon($startDate));
        }

        if (!is_null($endDate)) {
            $result->put('end_date', $this->convertDateToCarbon($endDate));
        }

        return $result->toArray();
    }

    public function convertDateToCarbon(int $date)
    {
        return now()->createFromTimestampMs($date);
    }

    public function getAssignMe(): LengthAwarePaginator
    {
        return $this->assignMe()
            ->with(['operator', 'requestedBy'])
            ->latest()
            ->paginate(10);
    }

    private function assignMe()
    {
        return $this->repository->whereAssignUser(Auth::id());
    }
}
