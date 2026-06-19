<?php

namespace Modules\SimCharge\Enums;


enum HealthStatusEnum: string
{

    case VALID = 'valid';
    case REPORTED = 'reported';
    case INVALID = 'invalid';


    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }
}
