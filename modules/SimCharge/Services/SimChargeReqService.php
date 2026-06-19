<?php

namespace Modules\SimCharge\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ValidatedInput;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\DTOs\RequisitionResultDTO;
use Modules\SimCharge\Filters\SimChargeReqFilter;
use Modules\SimCharge\Repositories\SimChargeReqRepository;

class SimChargeReqService
{
    public function __construct(
        protected SimChargeReqRepository $repository,
    ) {}

    public function createAndAttach(array $data, array|Collection $simChargeIds, ?int $assigned): Model
    {
        $chargeRequisition = $this->repository->create($data);

        $chargeRequisition->simCharges()
            ->attach($simChargeIds, ['assigned_to' => $assigned, 'assigned_by' => Auth::id()]);

        return $chargeRequisition;
    }

    public function paginateWithFilter(ValidatedInput $data): RequisitionResultDTO
    {
        $dateFilter = $this->prepareDateFilter($data->start_date, $data->end_date);

        $data = $data->merge($dateFilter);

        $filterClass = new SimChargeReqFilter($data->toArray());

        $baseQuery = $this->repository->filter($filterClass);

        $totalAssignedAmount = $baseQuery->sum('assigned_amount');
        
        $chargeRequisitions = $baseQuery->with(['target', 'requestedBy', 'operator'])->latest()->paginate(10);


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
}
