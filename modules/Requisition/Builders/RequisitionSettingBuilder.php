<?php

namespace Modules\Requisition\Builders;

use Illuminate\Database\Eloquent\Builder;
use Modules\Requisition\Enums\ScheduleTypeEnum;


class RequisitionSettingBuilder extends Builder
{

     public function unexpired(): static
     {
          return $this
               ->where(fn($subQuery) => $subQuery->always())
               ->orWhere(fn($subQuery) => $subQuery->dateRangeValid())
               ->orWhere(fn($subQuery) => $subQuery->dayOfMonthValid());
     }

     public function always(): static
     {
          return $this->where('schedule_type', ScheduleTypeEnum::ALWAYS);
     }

     public function dateRangeValid(): static
     {
          $now = now()->getTimestampMs();
          return $this->where('schedule_type', ScheduleTypeEnum::DATE_RANGE)
               ->where('payload->start', '<=', $now)
               ->where('payload->end', '>=', $now);
     }

     public function dayOfMonthValid(): static
     {
          $now = now()->day;
          return $this->where('schedule_type', ScheduleTypeEnum::DAY_OF_MONTH)
               ->where('payload->start', '<=', $now)
               ->where('payload->end', '>=', $now);
     }
}
