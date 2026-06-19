<?php

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\User;

class UserFactory extends Factory
{

    protected $model = User::class;

    public function definition()
    {
        return [
            'personal_code' => rand(1000, 9999),
            'password' => Hash::make(12345678),
            'status' => 'active',
        ];
    }

    public function withSubUsers(int $count = 1)
    {
        return $this->afterCreating(function (User $user) use ($count) {
            User::factory()
                ->count($count)
                ->create([
                    'parent_id' => $user->id, // Assuming there's a parent_id field to establish the relationship
                    // Add any other fields specific to sub-users
                ]);
        });
    }

    public function withNestedSubUsers(int $levels = 1, int $count = 1)
    {
        return $this->afterCreating(function (User $user) use ($levels, $count) {
            if ($levels <= 0) {
                return;
            }

            $subUsers = User::factory()
                ->count($count)
                ->create([
                    'parent_id' => $user->id, // Assuming there's a parent_id field
                ]);

            if ($levels > 1) {
                foreach ($subUsers as $subUser) {
                    User::factory()->withNestedSubUsers($levels - 1, $count)->create([
                        'parent_id' => $subUser->id,
                    ]);
                }
            }
        });
    }

}
