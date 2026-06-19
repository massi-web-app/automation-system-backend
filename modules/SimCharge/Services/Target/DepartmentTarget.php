<?php

namespace Modules\SimCharge\Services\Target;

use Modules\SimCharge\Contracts\TargetResolverInterface;

class DepartmentTarget implements TargetResolverInterface
{

     public function getAssignee(?int $targetId = null): ?int
     {
          return null;
     }

     public function getTargetType(): ?string
     {
          return 'department';
     }
}
