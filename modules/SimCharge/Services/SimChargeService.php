<?php

namespace Modules\SimCharge\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ValidatedInput;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\DTOs\SimChargeTotalDTO;
use Modules\SimCharge\Filters\SimChargeFilter;
use Modules\SimCharge\Repositories\SimChargeRepository;
use Modules\SimCharge\Enums\Permissions\SimChargePermissionEnum;

class SimChargeService
{
    public function __construct(
        protected SimChargeRepository $repository,
    ) {}

    public function getAll()
    {
        return $this->repository
            ->withCreatedBy()
            ->get();
    }

    public function paginateWithFilter(ValidatedInput $data): SimChargeTotalDTO
    {
        $user = Auth::user();

        $dateFilter = $this->prepareDateFilter($data->start_date, $data->end_date);

        $data = $data->merge($dateFilter);

        $filterClass = new SimChargeFilter($data->toArray());

        $baseQuery = $this->repository->filter($filterClass);

        if ($this->canOnlyViewOwn($user)) {
            $baseQuery->whereCreatedBy($user->id);
        }

        $sumAmount = $baseQuery->sum('amount');

        $relations = ['operator', 'createdBy', 'chargeRequisition.target', 'chargeRequisition.requestedBy'];

        $simCharges = $baseQuery->with($relations)
            ->latest()
            ->paginate(10);


        return new SimChargeTotalDTO($simCharges, $sumAmount);
    }

    public function getAvailableSimCharges(int $operatorId): Collection
    {
        return $this->repository
            ->whereOperator($operatorId)
            ->whereAvailable()
            ->whereValid()
            ->selectAndGroupByAmount()
            ->pluck('count_amount', 'amount');
    }

    public function getByCombination(array $combination, int $operatorId): Collection
    {
        $simCharges = collect();

        foreach ($combination as $amount => $quantity) {

            $partial = $this->repository
                ->whereAmount($amount)
                ->whereAvailable()
                ->whereValid()
                ->whereOperator($operatorId)
                ->limit($quantity)
                ->get();

            $simCharges = $simCharges->merge($partial);
        }

        return $simCharges;
    }

    public function simChargeUsed(Collection $ids)
    {
        return $this->repository->updateUsedStatus($ids);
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

    public function find(mixed $id)
    {
        return $this->repository->find($id);
    }

    private function canOnlyViewOwn(Model $user)
    {
        return $user->hasPermission(SimChargePermissionEnum::ViewOwn) && !$user->hasPermission(SimChargePermissionEnum::ViewAny);
    }
}
