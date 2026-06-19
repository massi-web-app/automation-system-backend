<?php

namespace Modules\SimCharge\Enums;


enum TargetKindEnum: string
{

    case SELF = 'self';
    case USER = 'user';
    case DEPARTMENT = 'department';
    case OTHER = 'other';


    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }
}
