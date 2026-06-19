<?php

namespace Modules\Department\Services\Validation\Deletion\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Core\Interfaces\SimCharge\SimChargeGatewayInterface;

class UsedInSimCharge
{
     public function __construct(
          private SimChargeGatewayInterface $simChargeGateway,
     ) {}

     public function __invoke(Model $department, Closure $next)
     {
          if ($this->existInSimCharge($department->id)) {
               throw ValidationException::withMessages([
                    "sim_charge" => "برای این دپارتمان ، درخواست شارژ ثبت شده و امکان حذف وجود ندارد"
               ]);
          }

          return $next($department);
     }

     private function existInSimCharge(int $departmentId)
     {
          return $this->simChargeGateway->existsSimChargeRequisitionForDepartment($departmentId);
     }
}
