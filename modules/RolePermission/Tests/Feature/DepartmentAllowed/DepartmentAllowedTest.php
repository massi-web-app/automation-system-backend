<?php

namespace Modules\RolePermission\Tests\Feature\DepartmentAllowed;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\RolePermission\Tests\Traits\DepartmentAllowed\HasDepartmentAllowedTestData;
use Modules\RolePermission\Tests\Traits\DepartmentAllowed\HasDepartmentAllowedTestRoute;
use Modules\RolePermission\Tests\Traits\HasAuthentication;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestData;

class DepartmentAllowedTest extends TestCase
{
    use RefreshDatabase, HasAuthentication, HasDepartmentAllowedTestData, HasDepartmentAllowedTestRoute, HasRoleTestData;


    public function setUp(): void
    {
        parent::setUp();

        $this->authenticateUser();
    }

    public function test_user_can_sync_department_allowed_role()
    {
        $departments = $this->createDepartment(rand(1, 4))->pluck('id');
        $roles = $this->createRole(rand(1, 4))->pluck('id');

        $data = compact('departments', 'roles');

        $response = $this->syncRoute($data);

        $response->assertOk()
            ->assertJson([
                "status" => "success"
            ]);

        $departments->crossJoin($roles)->each(function ($pair) {
            [$departmentId, $roleId] = $pair;

            $this->assertDatabaseHas('department_allowed_roles', [
                'department_id' => $departmentId,
                'role_id' => $roleId,
            ]);
        });
    }

    public function test_user_can_get_roles(): void
    {
        $departments = $this->createDepartment(rand(1, 4));
        $roles = $this->createRole(rand(1, 4));

        $departments->each(function ($department) use ($roles) {
            $roles->each(function ($role) use ($department) {

                $this->createDepartmentAllowed(attributes: [
                    'role_id' => $role->id,
                    'department_id' => $department->id
                ]);
            });
        });

        $response = $this->getRolesRoute($departments->random()->id);

        $response->assertOk()
            ->assertJsonCount($roles->count(), 'data');
    }
}
