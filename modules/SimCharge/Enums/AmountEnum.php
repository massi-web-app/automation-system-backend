<?php

namespace Modules\SimCharge\Enums;


enum AmountEnum: int
{

    case FIVE_THOUSAND = 5000;
    case TEN_THOUSAND = 10000 ;
    case TWENTY_THOUSAND = 20000;
    case FIFTY_THOUSAND = 50000;
    case HUNDRED_THOUSAND  = 100000;

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }
}
