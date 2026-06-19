<?php

namespace Modules\RolePermission\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\RolePermission\Models\UserDepartmentRole;

class UserDepartmentRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = UserDepartmentRole::class;

    public function definition(): array
    {
        return [
            'department_id' => fake()->randomNumber(4),
            'user_id' => fake()->randomNumber(4),
            'role_id' => fake()->randomNumber(4),
        ];
    }
}
