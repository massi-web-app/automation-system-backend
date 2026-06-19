<?php

namespace Modules\Product\Services\ReceiptService\ValueObjects;

class RelationLabel
{
    private const LABELS = [
        'parent' => 'محصول والد',
        'child' => 'قطعه داخلی',
        'self' => 'محصول اصلی',
    ];

    public static function getLabel(string $relationType): string
    {
        return self::LABELS[$relationType] ?? 'محصول مرتبط';
    }

    public static function getAllLabels(): array
    {
        return self::LABELS;
    }

}
