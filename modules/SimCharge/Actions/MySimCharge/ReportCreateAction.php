<?php

namespace Modules\SimCharge\Actions\MySimCharge;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ValidatedInput;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Services\SimChargeService;

class ReportCreateAction
{
     public function __construct(
          private SimChargeService $simChargeService,
     ) {}

     public function execute(ValidatedInput $data): void
     {

          DB::beginTransaction();

          $simCharge = $this->simChargeService->find($data->sim_charge_id);

          $assignment = $simCharge->assignment;

          $simCharge->health_status = HealthStatusEnum::REPORTED;

          $simCharge->reports()->create([
               'assignment_id' => $assignment->id,
               'reported_by' => Auth::id(),
               'description' => $data->description
          ]);

          $simCharge->save();

          DB::commit();
     }
}
