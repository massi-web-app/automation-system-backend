<?php

namespace Modules\User\Tests\Traits;

use Laravel\Sanctum\Sanctum;
use Modules\User\Models\User;
use Modules\RolePermission\Models\Role;



trait HasAuthentication
{

     public function authenticateUser()
     {
          $user = User::factory()->create();
          $role = Role::create(['name' => 'مدیر سیستم']);
          $user->departmentRoles()->create(['role_id' => $role->id, 'department_id' => 1]);
          Sanctum::actingAs($user, ['*']);
          return $user;
     }
}
