<?php

namespace Modules\User\Validators\User\Rules;

use Closure;
use Modules\User\Models\User;
use Illuminate\Validation\ValidationException;

class HasOpenRequisition
{

     public function __invoke(User $user, Closure $next)
     {
          if ($user->requisitions()->whereOpen()->exists()) {
               throw ValidationException::withMessages([
                    "user" => $this->getMessage()
               ]);
          }

          return $next($user);
     }

     private function getMessage(): string
     {
          return "کاربر مورد نظر دارای درخواست باز می‌باشد ";
     }
}
