<?php

namespace Modules\Department\Tests\Feature;

use Tests\TestCase;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Department\Tests\Traits\CreatesTestDepartment;
use Modules\Department\Tests\Traits\HasAuthentication;
use Modules\Department\Tests\Traits\RouteTestDepartment;

// TODO: add authenticate user for all method
class DepartmentCrudTest extends TestCase
{
    use RefreshDatabase, CreatesTestDepartment, RouteTestDepartment, HasAuthentication;

    protected $auth;

    public function setUp(): void
    {
        parent::setUp();

        $this->auth = $this->authenticateUser();
    }

    public function test_user_can_create_department(): void
    {
        $data = $this->getRawData();
        $response = $this->storeRoute($data);


        $response->assertCreated()
            ->assertJsonStructure([
                'data' => ['id', 'title']
            ]);

        $this->assertDatabaseHas('departments', $data);
    }

    public function test_user_can_read_a_department()
    {
        $department = $this->createDepartment(
            attributes: ['created_by_id' => $this->auth->id]
        );

        $response = $this->showRoute($department);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $department->id,
                    'title' => $department->title,
                ]
            ]);
    }

    public function test_user_can_read_departments()
    {
        $count = 5;

        $this->createMultiDepartments($count, attributes: ['created_by_id' => $this->auth->id]);

        $response = $this->indexRoute();

        $response->assertOk();

        $response->assertJsonCount($count, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title'],
            ],
        ]);
    }

    public function test_user_can_update_department()
    {
        $data = $this->getRawData();

        $department = $this->createDepartment(
            attributes: ['created_by_id' => $this->auth->id]
        );

        $response = $this->updateRoute($department, ['title' => $data['title']]);

        $response->assertOk();

        $this->assertDatabaseHas('departments',  ['title' => $data['title']]);
    }


    public function test_user_can_delete_department()
    {
        $department = $this->createDepartment(
            attributes: ['created_by_id' => $this->auth->id, 'id' => 100]
        );

        $response = $this->deleteRoute($department);

        $response->assertOk();

        $this->assertDatabaseMissing('departments',  [
            'id' => $department->id,
            'deleted_at' => null
        ]);
    }
}
