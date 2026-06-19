<?php

namespace Modules\SimCharge\Actions\SimCharge;

use Illuminate\Support\Facades\DB;
use Modules\SimCharge\Models\SimCharge;

class UpdateAction
{

     public function execute(SimCharge $simCharge, array $data): SimCharge
     {

          $simCharge->fill($data);

          DB::beginTransaction();

          if ($simCharge->isDirty()) $simCharge->save();

          if ($this->wasChangedToAvailable($simCharge)) {
               $this->deleteAssignment($simCharge);
          }

          DB::commit();

          return $simCharge;
     }

     private function wasChangedToAvailable(SimCharge $simCharge): bool
     {
          return $simCharge->wasChanged('usage_status') && $simCharge->isAvailable();
     }

     private function deleteAssignment(SimCharge $simCharge): void
     {
          $this->decrementAmountRequisition($simCharge);
          $simCharge->assignment()->delete();
     }

     private function decrementAmountRequisition(SimCharge $simCharge): void
     {
          $simCharge->chargeRequisition()
               ->decrement('assigned_amount', $simCharge->amount_value);
     }
}
