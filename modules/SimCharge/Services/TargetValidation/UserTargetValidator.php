<?php

namespace Modules\SimCharge\Services\TargetValidation;

use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\SimCharge\Contracts\TargetValidator;

class UserTargetValidator implements TargetValidator
{
     public function __construct(
          private UserGatewayInterface $userGateway
     ) {}

     public function validate(mixed $targetId): bool
     {
          return filled($targetId) && $this->userGateway->userExists($targetId);
     }
}
