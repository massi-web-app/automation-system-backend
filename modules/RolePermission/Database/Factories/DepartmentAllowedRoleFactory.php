<?php

namespace Modules\RolePermission\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\RolePermission\Models\DepartmentAllowedRole;

class DepartmentAllowedRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = DepartmentAllowedRole::class;

    public function definition(): array
    {
        return [
            'department_id' => fake()->randomNumber(1),
            'role_id' => fake()->randomNumber(1),
        ];
    }
}
