<?php

namespace Modules\SimCharge\Services\Target;

use Modules\SimCharge\Enums\TargetKindEnum;
use Modules\SimCharge\Contracts\TargetResolverInterface;

class TargetFactory
{
     public static function make(string $type): TargetResolverInterface
     {
          $typeEnum = TargetKindEnum::tryFrom($type);

          return match ($typeEnum) {
               TargetKindEnum::USER => (new UserTarget()),
               TargetKindEnum::SELF => (new SelfTarget()),
               TargetKindEnum::DEPARTMENT => (new DepartmentTarget()),
               TargetKindEnum::OTHER => (new OtherTarget()),

               default => throw new \InvalidArgumentException("Unsupported target type: {$type}")
          };
     }
}
