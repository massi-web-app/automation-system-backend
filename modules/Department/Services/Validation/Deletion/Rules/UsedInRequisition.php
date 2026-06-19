<?php

namespace Modules\Department\Services\Validation\Deletion\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\Requisition;
use Illuminate\Validation\ValidationException;

class UsedInRequisition
{

     public function __invoke(Model $department, Closure $next)
     {
          if ($this->existInRequisition($department->id)) {
               throw ValidationException::withMessages([
                    "requisition" => "برای این دپارتمان درخواست ثبت شده و امکان حذف وجود ندارد"
               ]);
          }

          return $next($department);
     }

     private function existInRequisition(int $departmentId)
     {
          return Requisition::where('department_id', $departmentId)
               ->exists();
     }
}
