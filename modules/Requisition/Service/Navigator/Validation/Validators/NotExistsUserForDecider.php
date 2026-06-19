<?php

namespace Modules\Requisition\Service\Navigator\Validation\Validators;

use Closure;
use Modules\Requisition\DTOs\StepFinderValidatorDTO;
use Modules\Requisition\Contracts\Navigator\ValidationStep;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Service\Navigator\Validation\Engine\ValidationResult;

class NotExistsUserForDecider implements ValidationStep
{

     public function __construct(
          protected RolePermissionGatewayInterface $rolePermissionGateway
     ) {}

     public function handle(StepFinderValidatorDTO $dto, Closure $next): ValidationResult
     {
          if ($dto->decider->isUserDecider()) {
               return $next($dto);
          }

          if ($this->notExistUser($dto)) {
               return ValidationResult::skip();
          }

          return $next($dto);
     }

     private function notExistUser($dto): bool
     {
          return !$this->rolePermissionGateway->existsUserForRole($dto->decider->deciderId, $dto->requester->userId);
     }
}
