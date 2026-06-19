<?php

namespace Modules\SimCharge\Services\Target;

use Modules\SimCharge\Contracts\TargetResolverInterface;

class UserTarget implements TargetResolverInterface
{
     public function getAssignee(?int $targetId = null): ?int
     {
          throw_if(
               is_null($targetId),
               \InvalidArgumentException::class,
               "target_id cannot be null"
          );

          return $targetId;
     }

     public function getTargetType(): ?string
     {
          return 'user';
     }
}
