<?php

namespace Modules\Requisition\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Requisition\Models\ActionType;
use Modules\Requisition\Helpers\ActionTypeConfig;

class ActionTypeSeeder extends Seeder
{

    private const MODEL = ActionType::class;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        foreach (ActionTypeConfig::seeder() as $code => $record) {
            (self::MODEL)::updateOrCreate([
                'code' => $code,
            ], $record);
        }
    }
}