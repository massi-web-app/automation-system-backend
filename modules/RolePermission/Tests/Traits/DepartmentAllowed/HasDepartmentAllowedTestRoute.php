<?php

namespace Modules\RolePermission\Tests\Traits\DepartmentAllowed;

use Illuminate\Testing\TestResponse;



trait HasDepartmentAllowedTestRoute
{

     protected const BASE_NAME = 'department-allowed-roles';

     private function getRolesRoute($departmentId): TestResponse
     {
          return $this->getJson(
               route(
                    self::BASE_NAME . '.' . 'get_roles',
                    ['departmentId' => $departmentId]
               )
          );
     }

     private function syncRoute(array $data): TestResponse
     {
          return $this->postJson(
               route(self::BASE_NAME . '.' . 'sync'),
               $data
          );
     }
}
