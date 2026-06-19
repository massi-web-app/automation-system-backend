<?php

namespace Modules\SimCharge\Contracts;

interface TargetValidator
{
     public function validate(mixed $targetId): bool;
}
