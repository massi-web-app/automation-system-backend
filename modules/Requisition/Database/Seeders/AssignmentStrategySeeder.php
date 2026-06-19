<?php

namespace Modules\Requisition\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Requisition\Helpers\AssignmentStrategyConfig;
use Modules\Requisition\Models\AssignmentStrategy;

class AssignmentStrategySeeder extends Seeder
{

    private const MODEL = AssignmentStrategy::class;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        foreach (AssignmentStrategyConfig::seeder() as $code => $record) {
            (self::MODEL)::updateOrCreate([
                'code' => $code,
            ], $record);
        }
    }
}
