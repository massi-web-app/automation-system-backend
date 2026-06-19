<?php
namespace Modules\Requisition\Tests\Feature\RequisitionType;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\Requisition\Models\RequisitionType;
use Modules\Requisition\Tests\Trait\HasAuthentication;
use Tests\TestCase;

class RequisitionTypesTest extends TestCase
{
    use RefreshDatabase, WithFaker,HasAuthentication;
    protected $auth;

    protected string $baseUrl = '/api/requisition/requisition-types';

    protected function setUp(): void
    {
        parent::setUp();
        $this->auth = $this->authenticateUser();
        // Add any additional setup if needed (authentication, etc.)
        $this->withoutMiddleware('check.permission');
    }

    public function test_it_can_list_requisition_types()
    {
        // Arrange
        $requisitionTypes = RequisitionType::factory()->count(3)->create();

        // Act
        $response = $this->getJson($this->baseUrl.'/list');

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'title'
                    ]
                ]
            ])
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_it_returns_empty_list_when_no_requisition_types_exist()
    {
        // Act
        $response = $this->getJson($this->baseUrl.'/list');

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'requisition types list',
                'data' => []
            ]);
    }

    public function test_it_can_create_a_new_requisition_type()
    {
        // Arrange
        $data = [
            'title' => 'New Requisition Type'
        ];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'have been created new request types'
            ]);

        $this->assertDatabaseHas('requisition_types', [
            'title' => 'New Requisition Type'
        ]);
    }

    public function test_it_validates_required_title_when_creating_requisition_type()
    {
        // Arrange
        $data = [];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_minimum_length_when_creating_requisition_type()
    {
        // Arrange
        $data = [
            'title' => 'A' // Only 1 character, minimum is 2
        ];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_maximum_length_when_creating_requisition_type()
    {
        // Arrange
        $data = [
            'title' => str_repeat('A', 256) // 256 characters, maximum is 255
        ];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_uniqueness_when_creating_requisition_type()
    {
        // Arrange
        $existingType = RequisitionType::factory()->create([
            'title' => 'Existing Type'
        ]);

        $data = [
            'title' => 'Existing Type'
        ];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_must_be_string_when_creating_requisition_type()
    {
        // Arrange
        $data = [
            'title' => 123 // Not a string
        ];

        // Act
        $response = $this->postJson($this->baseUrl.'/store', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_can_update_an_existing_requisition_type()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create([
            'title' => 'Original Title'
        ]);

        $data = [
            'title' => 'Updated Title'
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'have been updated request types'
            ]);

        $this->assertDatabaseHas('requisition_types', [
            'id' => $requisitionType->id,
            'title' => 'Updated Title'
        ]);
    }

    public function test_it_validates_required_title_when_updating_requisition_type()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create();
        $data = [];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_minimum_length_when_updating_requisition_type()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create();
        $data = [
            'title' => 'A' // Only 1 character, minimum is 2
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_maximum_length_when_updating_requisition_type()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create();
        $data = [
            'title' => str_repeat('A', 256) // 256 characters, maximum is 255
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_validates_title_uniqueness_when_updating_requisition_type_except_itself()
    {
        // Arrange
        $requisitionType1 = RequisitionType::factory()->create([
            'title' => 'Type One'
        ]);
        $requisitionType2 = RequisitionType::factory()->create([
            'title' => 'Type Two'
        ]);

        $data = [
            'title' => 'Type One' // Trying to use title of another record
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType2->id}/update", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_allows_updating_requisition_type_with_same_title()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create([
            'title' => 'Same Title'
        ]);

        $data = [
            'title' => 'Same Title' // Same title should be allowed for the same record
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'have been updated request types'
            ]);
    }

    public function test_it_validates_title_must_be_string_when_updating_requisition_type()
    {
        // Arrange
        $requisitionType = RequisitionType::factory()->create();
        $data = [
            'title' => 123 // Not a string
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$requisitionType->id}/update", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_returns_404_when_updating_non_existent_requisition_type()
    {
        // Arrange
        $nonExistentId = 999999;
        $data = [
            'title' => 'Updated Title'
        ];

        // Act
        $response = $this->putJson("{$this->baseUrl}/{$nonExistentId}/update", $data);

        // Assert
        $response->assertStatus(404);
    }

}
