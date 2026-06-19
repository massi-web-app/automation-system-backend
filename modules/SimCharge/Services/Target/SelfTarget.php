<?php

namespace Modules\SimCharge\Services\Target;

use Illuminate\Support\Facades\Auth;
use Modules\SimCharge\Contracts\TargetResolverInterface;

class SelfTarget implements TargetResolverInterface
{
     public function getAssignee(?int $targetId = null): ?int
     {
          return Auth::id();
     }

     public function getTargetType(): ?string
     {
          return null;
     }
}
