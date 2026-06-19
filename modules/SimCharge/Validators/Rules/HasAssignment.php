<?php

namespace Modules\SimCharge\Validators\Rules;

use Closure;
use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Repositories\AssignmentRepository;
use Modules\SimCharge\Validators\Exceptions\HasAssignmentException;

class HasAssignment
{
     public function __construct(
          private AssignmentRepository $assignmentRepo,
     ) {}

     public function __invoke(SimCharge $simCharge, Closure $next)
     {
          if ($this->existsInAssignment($simCharge->id)) {
               throw new HasAssignmentException();
          }

          return $next($simCharge);
     }

     public function existsInAssignment(int $simChargeId): bool
     {
          return $this->assignmentRepo->whereSimCharge($simChargeId)
               ->exists();
     }
}
