<?php

namespace Modules\SimCharge\Actions\SimCharge;

use Illuminate\Database\Eloquent\Collection;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Enums\UsageStatusEnum;
use Modules\SimCharge\Repositories\SimChargeRepository;

class AnalyticsAction
{

     public function __construct(
          private SimChargeRepository $repository
     ) {}

     public function execute(): Collection
     {
          return $this->repository
               ->with('operator')
               ->groupByOperatorAmount()
               ->selectCountByUsageStatus(UsageStatusEnum::USED)
               ->selectCountByHealthStatus(HealthStatusEnum::INVALID)
               ->selectCountByHealthStatus(HealthStatusEnum::REPORTED)
               ->selectTotalCount()
               ->orderByOperator()
               ->orderByAmount()
               ->get();
     }
}
