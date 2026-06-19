<?php

namespace Modules\User\Validators\User\Rules;

use Closure;
use Modules\User\Models\User;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionStep;

class UsedInStep
{

     public function __invoke(User $user, Closure $next)
     {
          if ($this->existsStep($user->id)) {
               throw ValidationException::withMessages([
                    "user" => $this->getMessage()
               ]);
          }

          return $next($user);
     }

     private function existsStep(int $userId)
     {
          return RequisitionStep::where('approver_type', 'user')
               ->where('approver_id', $userId)
               ->exists();
     }

     private function getMessage(): string
     {
          return "کاربر مورد نظر به عنوان تایید کننده در درخواستی ثبت شده است ";
     }
}
