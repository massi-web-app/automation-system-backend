<?php

namespace Modules\SimCharge\Contracts;

interface TargetResolverInterface
{
     public function getAssignee(?int $targetId = null): ?int;
     public function getTargetType(): ?string;
}
