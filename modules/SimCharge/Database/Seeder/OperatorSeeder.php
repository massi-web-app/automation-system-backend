<?php

namespace Modules\SimCharge\Database\Seeder;

use Illuminate\Database\Seeder;
use Modules\SimCharge\Enums\OperatorEnum;
use Modules\SimCharge\Models\Operator;

class OperatorSeeder extends Seeder
{

    public function run(): void
    {
        foreach (OperatorEnum::cases() as $operatorEnumClass) {

            Operator::updateOrCreate(
                ['name' => $operatorEnumClass->value],
                ['display_name' => $operatorEnumClass->label()]
            );
        }

        $this->command->info('operator seeded successfully!');
    }
}
