<?php

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Models\Colleague;

class ColleagueFactory extends Factory
{
    protected $model = Colleague::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'national_code' => (string)$this->faker->numberBetween(1000000000, 9999999999),
            'phone' => $this->faker->unique()->phoneNumber,
            'signature_path' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
