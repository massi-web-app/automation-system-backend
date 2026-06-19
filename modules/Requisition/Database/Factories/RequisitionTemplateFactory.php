<?php

namespace Modules\Requisition\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Requisition\Models\RequisitionTemplate;

class RequisitionTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = RequisitionTemplate::class;

    public function definition(): array
    {
        return [
            'title' => fake('fa_IR')->unique()->jobTitle(),
            'description' => fake('fa_IR')->paragraph(1),
            'is_active' => fake('fa_IR')->boolean(),
            'requisition_type_id' => fake('fa_IR')->randomNumber(1)
        ];
    }
}
