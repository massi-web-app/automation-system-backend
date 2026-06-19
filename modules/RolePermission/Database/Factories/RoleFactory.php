<?php

namespace Modules\RolePermission\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\RolePermission\Models\Role;

class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Role::class;

    public function definition(): array
    {
        return [
            'name' => fake('fa_IR')->unique()->lastName(),
            'guard_name' => 'api'
        ];
    }

    public function withSpecificName(string $name)
    {
        return $this->state(fn() => ['name' => $name]);
    }
}
