<?php

namespace Modules\Department\Tests\Feature;

use Tests\TestCase;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Department\Tests\Traits\CreatesTestDepartment;
use Modules\Department\Tests\Traits\HasAuthentication;
use Modules\Department\Tests\Traits\RouteTestDepartment;

// TODO: add update test
class DepartmentValidationTest extends TestCase
{
    use RefreshDatabase, CreatesTestDepartment, RouteTestDepartment, HasAuthentication;

    protected $auth;

    public function setUp(): void
    {
        parent::setUp();

        $this->auth = $this->authenticateUser();
    }

    public function test_title_is_required_for_store()
    {
        $response = $this->storeRoute(['title' => null]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_title_must_not_exceed_255_characters_for_store()
    {
        $response = $this->storeRoute(['title' => str()->random(300)]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_title_must_unique_for_store()
    {
        $department = $this->createDepartment([
            'created_by_id' => $this->auth->id
        ]);
        $response = $this->storeRoute(['title' => $department->title]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_parent_id_must_be_valid_for_store()
    {
        $response = $this->storeRoute([
            'parent_id' => 999,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }
}
