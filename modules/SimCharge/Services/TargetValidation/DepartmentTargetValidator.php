<?php

namespace Modules\SimCharge\Services\TargetValidation;

use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\SimCharge\Contracts\TargetValidator;

class DepartmentTargetValidator implements TargetValidator
{
     public function __construct(
          private DepartmentGatewayInterface $departmentGateway
     ) {}

     public function validate(mixed $targetId): bool
     {
          return filled($targetId) && $this->departmentGateway->exitsDepartment($targetId);
     }
}
