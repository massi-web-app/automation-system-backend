<?php

namespace Modules\Requisition\Database\Factories;

use Modules\Requisition\Models\RequisitionStep;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequisitionStepFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = RequisitionStep::class;

    public function definition(): array
    {
        return [
            'title' => fake('fa_IR')->sentence(),
            'approver_id' => fake()->randomDigit(),
            'approver_type' => fake()->randomElement(['role', 'user']),
            'assignment_strategy_id' => fake()->randomDigit()
        ];
    }

    private function getFaker()
    {
        return fake();
    }
}