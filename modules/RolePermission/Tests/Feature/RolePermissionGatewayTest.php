<?php

namespace Modules\RolePermission\Tests\Feature;

use Mockery;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\RolePermission\Tests\Traits\Role\HasRoleTestData;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\RolePermission\Gateway\RolePermissionGateway;
use Modules\RolePermission\Models\Role;
use Modules\RolePermission\Models\UserDepartmentRole;

class RolePermissionGatewayTest extends TestCase
{
    use RefreshDatabase, HasRoleTestData;


    private const GATEWAY = RolePermissionGateway::class;
    private const GATEWAY_INTERFACE = RolePermissionGatewayInterface::class;
    private const USER_DEPARTMENT_ROLE_MODEL =  UserDepartmentRole::class;
    private const ROLE_MODEL =  Role::class;


    public function test_gateway_implements_interface()
    {
        $gateway = app(self::GATEWAY);

        $this->assertInstanceOf(self::GATEWAY_INTERFACE, $gateway);
    }

    public function test_exists_user_for_department()
    {
        $this->mock(self::GATEWAY_INTERFACE, function ($mock) {
            $mock->shouldReceive('existsUserForDepartment')
                ->once()
                ->with(5, 2)
                ->andReturn(true);
        });

        $gateway = app(self::GATEWAY_INTERFACE);

        $this->assertTrue($gateway->existsUserForDepartment(5,  2));
    }

    public function test_get_user_ids_by_department()
    {
        $this->mock(self::GATEWAY_INTERFACE, function ($mock) {
            $mock->shouldReceive('getUserIdsByDepartment')
                ->once()
                ->with(1)
                ->andReturn([100, 200]);
        });

        $gateway = app(self::GATEWAY_INTERFACE);

        $result = $gateway->getUserIdsByDepartment(1);
        $this->assertEquals([100, 200], $result);
    }

    public function test_factory_return_user_department_role_factory_instance()
    {
        $gateway = app(self::GATEWAY_INTERFACE);

        $factory = $gateway->userDepartmentRoleFactory();

        $this->assertInstanceOf(Factory::class, $factory);

        $userDepartmentRole = $factory->make();

        $this->assertInstanceOf(self::USER_DEPARTMENT_ROLE_MODEL, $userDepartmentRole);
    }

    public function test_factory_return_role_factory_instance()
    {
        $gateway = app(self::GATEWAY_INTERFACE);

        $factory = $gateway->roleFactory();

        $this->assertInstanceOf(Factory::class, $factory);

        $userDepartmentRole = $factory->make();

        $this->assertInstanceOf(self::ROLE_MODEL, $userDepartmentRole);
    }
}
