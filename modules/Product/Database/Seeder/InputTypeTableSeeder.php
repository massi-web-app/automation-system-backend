<?php

namespace Modules\Product\Database\Seeder;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Product\Enums\InputTypeEnum;
use Modules\Product\Models\InputType;

class InputTypeTableSeeder extends Seeder
{

    public function run(): void
    {
        InputType::query()->truncate();

        $inputTypes = [];
        $timestamp = now();

        foreach (InputTypeEnum::cases() as $inputType) {
            $inputTypes[] = [
                'title' => $inputType->value,
                "description" => $inputType->description(),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }


        InputType::query()->insert($inputTypes);

        $this->command->info('Input types seeded successfully!');
    }
}
