<?php

namespace Modules\SimCharge\Actions\MySimCharge;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ValidatedInput;
use Modules\SimCharge\DTOs\SimChargeAssignDTO;
use Modules\SimCharge\DTOs\SimChargeRequestDTO;
use Modules\SimCharge\Events\SimChargeRequested;
use Modules\SimCharge\Services\SimChargeService;
use Modules\SimCharge\Contracts\ChargeCombination;
use Modules\SimCharge\Services\SimChargeReqService;
use Modules\SimCharge\Services\Target\TargetFactory;

class RechargeRequestAction
{
     public function __construct(
          private ChargeCombination $chargeCombination,
          private SimChargeService $simChargeService,
          private SimChargeReqService $simChargeRequisitionService,
     ) {}

     public function execute(ValidatedInput $data): SimChargeAssignDTO
     {
          $targetFactory = TargetFactory::make($data->target_kind);

          DB::beginTransaction();

          $availableSimCharges = $this->simChargeService->getAvailableSimCharges($data->operator_id);

          $combinationResultDto = $this->chargeCombination->findClosest($availableSimCharges, $data->requested_amount);

          if ($combinationResultDto->isEmpty()) {
               DB::rollBack();
               return $this->generateDto();
          };

          $simCharges = $this->simChargeService
               ->getByCombination($combinationResultDto->combination, $data->operator_id);

          $data = $data->merge([
               'requested_by' => Auth::id(),
               'target_type' => $targetFactory->getTargetType(),
               'assigned_amount' => $combinationResultDto->total
          ]);

          $assignDto = new SimChargeRequestDTO(
               $data->all(),
               $simCharges->pluck('id'),
               $targetFactory->getAssignee($data->target_id)
          );

          event(new SimChargeRequested($assignDto));

          DB::commit();

          return $this->generateDto($simCharges, $combinationResultDto->total);
     }

     private function generateDto(?Collection $simCharges = null, int $total = 0)
     {
          return is_null($simCharges) ?
               new SimChargeAssignDTO(collect(), 0) :
               new SimChargeAssignDTO($simCharges, $total);
     }
}
