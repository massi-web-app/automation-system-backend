<?php

namespace Modules\Requisition\Enums;


enum ReviewStateEnum: string
{

    case Waiting = 'waiting';
    case Seen = 'seen';
    case InProgress = 'in_progress';
    case NeedsInfo = 'needs_info';

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }
}
