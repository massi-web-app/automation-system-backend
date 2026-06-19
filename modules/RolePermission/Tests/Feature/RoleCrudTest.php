<?php

namespace Modules\RolePermission\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\RolePermission\Tests\Traits\HasAuthentication;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestData;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestRoute;

class RoleCrudTest extends TestCase
{
    use RefreshDatabase, HasRoleTestRoute, HasRoleTestData, HasAuthentication;


    public function setUp(): void
    {
        parent::setUp();

        $this->authenticateUser();
    }

    public function test_user_can_create_role(): void
    {
        $role = $this->makeRole();

        $response = $this->storeRoute($role->only('name'));

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => ['id', 'name']
            ]);

        $this->assertDatabaseHas('roles', $role->only('name'));
    }

    public function test_user_can_read_a_role()
    {
        $role = $this->createRole();

        $response = $this->showRoute($role);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $role->id,
                    'name' => $role->name,
                ]
            ]);
    }

    public function test_user_can_read_roles()
    {
        $count = 5;

        $this->createRole($count);

        $response = $this->indexRoute();

        $response->assertOk();

        $response->assertJsonCount($count + 1, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name'],
            ],
        ]);
    }

    public function test_user_can_update_role()
    {
        $roleNew = $this->makeRole();

        $roleOld = $this->createRole();

        $response = $this->updateRoute($roleOld, $roleNew->only('name'));

        $response->assertOk();

        $this->assertDatabaseHas('roles',  $roleNew->only('name'));
    }


    public function test_user_can_delete_role()
    {
        $role = $this->createRole();

        $response = $this->deleteRoute($role);

        $response->assertOk();

        $this->assertDatabaseMissing('roles',  $role->only('id', 'name'));
    }
}
