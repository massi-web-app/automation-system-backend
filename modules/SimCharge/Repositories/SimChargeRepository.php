<?php

namespace Modules\SimCharge\Repositories;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Enums\UsageStatusEnum;

class SimChargeRepository extends AbstractRepository
{

    public function __construct(SimCharge $simCharge)
    {
        parent::__construct($simCharge);
    }

    public function getMaxUserSerial(int $userId): int
    {
        $result = $this->where('created_by', $userId)
            ->max('user_serial');

        return $result ?? 0;
    }

    public function withCreatedBy(): static
    {
        $this->query->with('createdBy.colleague');
        return $this;
    }

    public function whereOperator(int $operatorId)
    {
        $this->query->where('operator_id', $operatorId);
        return $this;
    }

    public function whereAvailable()
    {
        $this->query->where('usage_status', UsageStatusEnum::AVAILABLE);
        return $this;
    }

    public function selectAndGroupByAmount()
    {
        $this->query->select('amount', DB::raw('count(*) as count_amount'))
            ->groupBy('amount');
        return $this;
    }

    public function whereAmount(int $amount)
    {
        $this->query->where('amount', $amount);
        return $this;
    }

    public function updateUsedStatus(array|Collection $ids)
    {
        $result =  $this->query
            ->whereIntegerInRaw('id', $ids)
            ->update(['usage_status' => 'used']);

        $this->resetQuery();
        return $result;
    }

    public function whereCode(string $code)
    {
        $this->query->where('code', $code);
        return $this;
    }

    public function whereLikeCode(string $code): static
    {
        $this->query->whereLike('code', "%$code%");
        return $this;
    }

    public function whereStartDate(Carbon $startDate): static
    {
        $this->query->whereDate('created_at', '>=', $startDate);
        return $this;
    }

    public function whereEndDate(Carbon $endDate): static
    {
        $this->query->whereDate('created_at', '<=', $endDate);
        return $this;
    }

    public function whereCreatedBy(int $userId): static
    {
        $this->query->where('created_by', $userId);
        return $this;
    }

    public function whereValid(): static
    {
        $this->query->where('health_status', 'valid');
        return $this;
    }

    public function delete(?SimCharge $simCharge = null): bool
    {
        return is_null($simCharge) ?
            $this->query->delete() :
            $simCharge->delete();
    }

    public function groupByOperatorAmount()
    {
        $this->query->select('operator_id', 'amount')
            ->groupBy('operator_id', 'amount');

        return $this;
    }

    public function selectCountByUsageStatus(UsageStatusEnum $usageStatus, ?string $alias = null): static
    {
        $status = $usageStatus->value;
        $alias ??= "{$status}_count";

        $this->query->addSelect(
            DB::raw("SUM(CASE WHEN usage_status = '{$status}' THEN 1 ELSE 0 END) as {$alias}")
        );

        return $this;
    }

    public function selectCountByHealthStatus(HealthStatusEnum $healthStatus, ?string $alias = null): static
    {
        $status = $healthStatus->value;
        $alias ??= "{$status}_count";

        $this->query->addSelect(
            DB::raw("SUM(CASE WHEN health_status = '{$status}' THEN 1 ELSE 0 END) as {$alias}")
        );

        return $this;
    }

    public function selectTotalCount(): static
    {
        $this->query->addSelect(DB::raw("count(*) as total"));
        return $this;
    }

    public function orderByOperator(): static
    {
        $this->query->orderBy('operator_id');
        return $this;
    }

    public function orderByAmount(): static
    {
        $this->query->orderBy('amount');
        return $this;
    }
}
