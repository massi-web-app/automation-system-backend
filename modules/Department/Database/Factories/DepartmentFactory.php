<?php

namespace Modules\Department\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Department\Models\Department;

class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->company(),
            'parent_id' => null,
            'created_by_id' => fake()->randomNumber(1)
        ];
    }

    public function withParent(): static
    {
        return $this->state(fn(array $attributes) => [
            'parent_id' => Department::inRandomOrder()->value('id'),

        ]);
    }

    public function withSpecificParent(int $parentId): static
    {
        return $this->state(fn() => ['parent_id' => $parentId]);
    }
}
