<?php

namespace Modules\Requisition\Enums;


enum ScheduleTypeEnum: string
{

    case DATE_RANGE = 'date_range';
    case DAY_OF_MONTH = 'day_of_month';
    case ALWAYS = 'always';

    
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }
}
