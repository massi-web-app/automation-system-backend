<?php

namespace Modules\User\Tests\Feature;

use Tests\TestCase;
use Modules\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Modules\RolePermission\Models\Role;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{

    use RefreshDatabase, WithFaker;

    public function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware('check.permission');
    }

    public function test_user_can_login_with_correct_credentials()
    {
        $password = $this->faker->password;

        $user = $this->createUser(compact('password'));

        $data = array_merge(['username' => $user->personal_code], compact('password'));

        $response = $this->loginRoute($data);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'token'
                ]
            ]);
    }

    public function test_user_cannot_login_with_invalid_personal_code()
    {
        $password = $this->faker->password;
        $username = $this->faker->randomNumber(4);

        $user = $this->createUser(compact('password'));

        $response = $this->loginRoute(compact('password', 'username'));

        $response->assertUnauthorized();
    }

    public function test_user_cannot_login_with_invalid_password()
    {
        $password = $this->faker->password;

        $user = $this->createUser();

        $data = array_merge(['username' => $user->personal_code], compact('password'));

        $response = $this->loginRoute($data);

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_logout()
    {
        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->logoutRoute($token);

        $response->assertOk();

        $this->assertCount(0, $user->tokens);
    }

    public function test_unauthenticated_user_cannot_logout()
    {
        $response = $this->logoutRoute();

        $response->assertUnauthorized();
    }

    private function createUser(array $attributes = [])
    {
        return User::factory()->create($attributes);
    }

    private function loginRoute(array $data): TestResponse
    {
        return $this->postJson(
            route('login'),
            $data
        );
    }

    private function logoutRoute(?string $token = null): TestResponse
    {
        return $token ?
            $this->withHeader('Authorization', "Bearer $token")->postJson(route('logout')) :
            $this->postJson(route('logout'));
    }
}
