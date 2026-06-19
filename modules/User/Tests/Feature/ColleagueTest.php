<?php

namespace Modules\User\Tests\Feature;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Modules\User\Models\User;
use Modules\User\Models\Colleague;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\User\Tests\Traits\HasAuthentication;

class ColleagueTest extends TestCase
{

    use RefreshDatabase, WithFaker, HasAuthentication;

    protected string $baseUrl = '/api/colleague_v1/colleague';


    public function setUp(): void
    {
        parent::setUp();

        $this->authenticateUser();
    }

    public function test_list_colleague()
    {
        Colleague::factory()->count(10)->create();

        $response = $this->getJson($this->baseUrl . '/list');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data',
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total'
                ]
            ])
            ->assertJson([
                'status' => "success",
            ]);


        $this->assertEquals(10, count($response->json('data')));
    }

    public function test_create_colleague()
    {
        $colleagueData = [
            "first_name" => $this->faker->firstName,
            "last_name" => $this->faker->lastName,
            "email" => $this->faker->unique()->safeEmail,
            "national_code" => (string)$this->faker->numberBetween(10000, 999999),
            "phone" => $this->faker->numberBetween(10000, 999999),
            "signature_path" => null,
            "user_id" => null
        ];

        $response = $this->postJson($this->baseUrl . '/create', $colleagueData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'first_name',
                    'last_name',
                    'email',
                    'national_code',
                    'phone',
                    'signature_path',
                    'created_at',
                    'updated_at'
                ]
            ])
            ->assertJson([
                'status' => 'success',
                'message' => 'new colleague created successfully',
                'data' => [
                    'first_name' => $colleagueData['first_name'],
                    'last_name' => $colleagueData['last_name'],
                    'email' => $colleagueData['email'],
                ]
            ]);

        $this->assertDatabaseHas('colleagues', [
            'first_name' => $colleagueData['first_name'],
            'last_name' => $colleagueData['last_name'],
            'email' => $colleagueData['email'],
        ]);
    }

    public function test_update_colleague_validation_errors()
    {
        $colleague = Colleague::factory()->create();
        $response = $this->putJson($this->baseUrl . '/' . $colleague->id, []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['first_name', 'last_name']);
    }

    public function test_update_nonexistent_colleague()
    {
        $nonExistentId = 9999999999999;


        $updatedData = [
            'first_name' => 'Updated First Name',
            'last_name' => 'Updated Last Name',
            'email' => 'updated.email@example.com',
        ];

        $response = $this->putJson("{$this->baseUrl}/{$nonExistentId}", $updatedData);


        $response->assertStatus(404);
    }

    public function test_email_uniqueness_validation_on_create()
    {
        $existingColleague = Colleague::factory()->create();

        $newColleagueData = [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $existingColleague->email, // Using existing email
            'national_code' => (string)$this->faker->numberBetween(1000000000, 9999999999),
            'phone' => $this->faker->phoneNumber,
        ];

        $response = $this->postJson($this->baseUrl . '/create', $newColleagueData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_phone_uniqueness_validation_on_create()
    {
        $existingColleague = Colleague::factory()->create([
            'phone' => '1234567890'
        ]);

        $newColleagueData = [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'national_code' => (string)$this->faker->numberBetween(1000000000, 9999999999),
            'phone' => '1234567890', // Using existing phone
        ];

        $response = $this->postJson($this->baseUrl . '/create', $newColleagueData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    public function test_it_can_soft_delete_a_colleague()
    {
        $colleague = Colleague::factory()->create();

        $response = $this->deleteJson(route('colleague.delete', $colleague->id));

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => null
            ]);

        $this->assertSoftDeleted('colleagues', [
            'id' => $colleague->id,
        ]);
    }


    // public function test_it_can_force_delete_a_colleague()
    // {
    //     $colleague = Colleague::factory()->create();

    //     $response = $this->deleteJson(route('colleague.delete', $colleague->id) . '?force=' . true);

    //     $response->assertStatus(200)
    //         ->assertJson([
    //             'status' => 'success',
    //             'message' => 'Colleague permanently deleted successfully',
    //             'data' => null
    //         ]);


    //     $this->assertDatabaseMissing('colleagues', [
    //         'id' => $colleague->id,
    //     ]);
    // }

    public function test_it_can_restore_a_soft_deleted_colleague()
    {
        // Create a colleague and soft delete it
        $colleague = Colleague::factory()->create();
        $colleague->delete();

        // Verify it's soft deleted
        $this->assertSoftDeleted('colleagues', [
            'id' => $colleague->id
        ]);

        // Send restore request
        $response = $this->putJson(route('colleague.restore', $colleague->id));

        // Assert response
        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Colleague restored successfully',
                'data' => null
            ]);

        // Assert the colleague is restored
        $this->assertDatabaseHas('colleagues', [
            'id' => $colleague->id,
            'deleted_at' => null
        ]);
    }


    public function test_it_returns_error_when_trying_to_delete_non_existent_colleague()
    {
        // Send delete request with non-existent ID
        $nonExistentId = 9999;
        $response = $this->deleteJson(route('colleague.delete', $nonExistentId));

        // Assert response
        $response->assertStatus(404);
    }

    public function test_it_returns_error_when_trying_to_restore_non_existent_colleague()
    {
        // Send restore request with non-existent ID
        $nonExistentId = 9999;
        $response = $this->putJson(route('colleague.restore', $nonExistentId));

        // Assert response
        $response->assertStatus(404);
    }
}
