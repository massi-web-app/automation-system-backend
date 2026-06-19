<?php

namespace Modules\Requisition\Actions\RequisitionTemplate;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionTemplate;

class DestroyAction
{

     public function execute(RequisitionTemplate $template): void
     {
          if ($this->requisitionPendingExists($template)) {
               throw ValidationException::withMessages([
                    "template" => "این الگو، درخواست باز در حال جریان دارد"
               ]);
          }

          DB::beginTransaction();

          $template->delete();

          DB::commit();
     }

     private function requisitionPendingExists(RequisitionTemplate $template): bool
     {
          return $template->requisitions()->where('status', 'pending')->exists();
     }
}
