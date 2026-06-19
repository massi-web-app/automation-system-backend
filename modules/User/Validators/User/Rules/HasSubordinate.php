<?php

namespace Modules\User\Validators\User\Rules;

use Closure;
use Modules\User\Models\User;
use Illuminate\Validation\ValidationException;

class HasSubordinate
{

     public function __invoke(User $user, Closure $next)
     {
          if ($user->subordinate()->exists()) {
               throw ValidationException::withMessages([
                    "user" => $this->getMessage()
               ]);
          }

          return $next($user);
     }

     private function getMessage(): string
     {
          return "کاربر دارای زیر مجموعه می‌باشد ";
     }
}
