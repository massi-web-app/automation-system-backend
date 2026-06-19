<?php

namespace Modules\RolePermission\Tests\Traits\DepartmentAllowed;

use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\RolePermission\Models\DepartmentAllowedRole;


trait HasDepartmentAllowedTestData
{

     protected const DEPARTMENT_GATEWAY = DepartmentGatewayInterface::class;

     private static function departmentAllowedModel(): string
     {
          return DepartmentAllowedRole::class;
     }

     public function createDepartmentAllowed(?int $count = null, array $attributes = [])
     {
          return $this->getFactory($count)->create($attributes);
     }

     public function makeDepartmentAllowed(?int $count = null, array $attributes = [])
     {
          return $this->getFactory($count)->make($attributes);
     }

     public function makeDepartment(?int $count = null, array $attributes = [])
     {
          return $this->getDepartmentFactory($count)
               ->make($attributes);
     }

     public function createDepartment(?int $count = null, array $attributes = [])
     {
          return $this->getDepartmentFactory($count)
               ->create($attributes);
     }

     private function getDepartmentFactory(?int $count)
     {
          return app(self::DEPARTMENT_GATEWAY)
               ->departmentFactory()
               ->count($count);
     }

     private function getFactory(?int $count)
     {
          return (self::departmentAllowedModel())::factory($count);
     }
}
