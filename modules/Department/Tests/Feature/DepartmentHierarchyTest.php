<?php

namespace Modules\Department\Tests\Feature;

use Tests\TestCase;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Department\Tests\Traits\CreatesTestDepartment;
use Modules\Department\Tests\Traits\HasAuthentication;
use Modules\Department\Tests\Traits\RouteTestDepartment;

// TODO: add authenticate user for all method 
class DepartmentHierarchyTest extends TestCase
{
    use RefreshDatabase, CreatesTestDepartment, RouteTestDepartment, HasAuthentication;

    protected $auth;

    public function setUp(): void
    {
        parent::setUp();

        $this->auth = $this->authenticateUser();
    }

    public function test_a_department_can_have_children()
    {
        $parent = $this->createDepartment(attributes: ['created_by_id' => $this->auth->id]);
        $child = $this->createDepartmentWithParent($parent->id, attributes: ['created_by_id' => $this->auth->id]);

        $this->assertEquals($parent->id, $child->parent_id);
        $this->assertTrue($parent->children->contains($child));
    }


    public function test_a_department_can_have_a_parent()
    {
        $parent = $this->createDepartment(attributes: ['created_by_id' => $this->auth->id]);
        $child = $this->createDepartmentWithParent(
            $parent->id,
            attributes: ['created_by_id' => $this->auth->id]
        );

        $this->assertEquals($parent->id, $child->parent_id);
        $this->assertEquals($child->parent->id, $parent->id);
    }
}
