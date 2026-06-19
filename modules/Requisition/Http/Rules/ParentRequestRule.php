<?php

namespace Modules\Requisition\Http\Rules;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Requisition\Contracts\Requisition\RequisitionService;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class ParentRequestRule implements ValidationRule
{

     public function __construct(
          private RequisitionService $requisitionService,
          private RequisitionFlowService $flowService,
     ) {}


     public function validate(string $attribute, mixed $value, Closure $fail): void
     {

          $requisitionId = (int) $value;

          if ($this->notExistsRequisitionForUser($requisitionId)) {

               $fail('شماره درخواست مرجع نا معتبر است');
          }
     }

     private function notExistsRequisitionForUser(int $requisitionId): bool
     {
          $user = Auth::user();

          if ($this->existInRequisition($user, $requisitionId)) return false;

          if ($this->existInFlow($user, $requisitionId)) return false;

          return true;
     }
     private function existInRequisition(Model $user, int $requisitionId): bool
     {
          return $this->requisitionService->existsUserRequisition($requisitionId, $user->id);
     }

     private function existInFlow(Model $user, int $requisitionId): bool
     {
          return $this->flowService
               ->existsUserRequisition($requisitionId, $user->id, $user->role_ids);
     }
}
