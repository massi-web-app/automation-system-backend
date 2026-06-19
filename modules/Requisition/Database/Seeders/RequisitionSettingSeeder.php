<?php

namespace Modules\Requisition\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Requisition\Enums\ScheduleTypeEnum;
use Modules\Requisition\Repositories\RequisitionSetting\RequisitionSettingRepository;

class RequisitionSettingSeeder extends Seeder
{

    public function __construct(
        private RequisitionSettingRepository $repository,
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->repository->updateOrCreate(
            ['schedule_type' => ScheduleTypeEnum::ALWAYS],
            ['payload' => null]
        );
    }
}
