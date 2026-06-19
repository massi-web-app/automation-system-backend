<?php

namespace Modules\RolePermission\Tests\Traits;

use Laravel\Sanctum\Sanctum;
use Modules\RolePermission\Models\Role;
use Modules\Core\Interfaces\User\UserGatewayInterface;



trait HasAuthentication
{

     private function getUserGateway()
     {
          return app(UserGatewayInterface::class);
     }

     private function userFactory()
     {
          return $this->getUserGateway()->userFactory();
     }

     public function authenticateUser()
     {
          $user = $this->userFactory()->create();
          $role = Role::create(['name' => 'مدیر سیستم']);
          $user->departmentRoles()->create(['role_id' => $role->id, 'department_id' => 1]);
          Sanctum::actingAs($user, ['*']);
          return $user;
     }
}
