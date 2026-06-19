<?php

namespace Modules\Product\Enums;

enum ProductState: string
{
    case STEP_ONE_COMPLETED = 'step_one_completed';
    case STEP_TWO_COMPLETED = 'step_two_completed';
    case COMPLETED = 'completed';
    case EXPIRED = 'expired';


    public function getNextStep(): ?string
    {
        return match ($this) {
            self::STEP_ONE_COMPLETED => 'two',
            self::STEP_TWO_COMPLETED => 'three',
            self::COMPLETED, self::EXPIRED => null,
        };
    }

    public function canProceedTo(ProductState $targetState): bool
    {
        return match ($this) {
            self::STEP_ONE_COMPLETED => $targetState == self::STEP_TWO_COMPLETED,
            self::STEP_TWO_COMPLETED => $targetState == self::COMPLETED,
            self::COMPLETED, self::EXPIRED => false,
        };
    }

}
