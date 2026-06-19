<?php

namespace Modules\Department\Services\Validation\Deletion\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class UsedInUserDepartmentRole
{

     public function __construct(
          private RolePermissionGatewayInterface $rolePermissionGateway,
     ) {}
     public function __invoke(Model $department, Closure $next)
     {
          if ($this->existInUserDepartmentRole($department->id)) {
               throw ValidationException::withMessages([
                    "user_department_role" => "بخاطر داشتن کاربر در دپارتمان امکان حذف وجود ندارد"
               ]);
          }

          return $next($department);
     }

     private function existInUserDepartmentRole(int $departmentId): bool
     {
          return !$this->rolePermissionGateway->isEmptyDepartment($departmentId);
     }
}
