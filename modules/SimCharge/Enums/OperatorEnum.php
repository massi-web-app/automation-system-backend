<?php

namespace Modules\SimCharge\Enums;


enum OperatorEnum: string
{

    case IRANCELL = 'irancell';
    case MCI = 'mci';
    case RIGHTEL = 'rightel';

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }

    public function label()
    {
        return match ($this) {
            self::IRANCELL => 'ایرانسل',
            self::MCI => 'همراه‌اول',
            self::RIGHTEL => 'رایتل'
        };
    }
}
