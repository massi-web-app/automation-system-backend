<?php

namespace Modules\RolePermission\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\RolePermission\Tests\Traits\HasAuthentication;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestData;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestRoute;

// TODO: add update test
class RoleValidationTest extends TestCase
{
    use RefreshDatabase, HasRoleTestRoute, HasRoleTestData, HasAuthentication;


    public function setUp(): void
    {
        parent::setUp();

        $this->authenticateUser();
    }

    public function test_name_is_required_on_store()
    {
        $response = $this->storeRoute(['name' => null]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_name_must_not_exceed_255_characters_on_store()
    {
        $response = $this->storeRoute(['name' => str()->random(256)]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_name_must_be_unique_on_store()
    {
        $role = $this->createRole();

        $response = $this->storeRoute($role->only('name'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_name_is_required_on_update()
    {
        $role = $this->createRole();

        $response = $this->updateRoute($role, ['name' => null]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_name_must_be_unique_on_update()
    {
        $roleOld = $this->createRole();

        $roleNew = $this->createRole();

        $response = $this->updateRoute($roleOld, $roleNew->only('name'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_name_can_remain_same_on_update()
    {
        $role = $this->createRole();

        $response = $this->updateRoute($role, $role->only('name'));

        $response->assertOk();
    }
}
