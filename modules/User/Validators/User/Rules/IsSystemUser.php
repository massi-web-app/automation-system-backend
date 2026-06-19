<?php

namespace Modules\User\Validators\User\Rules;

use Closure;
use Modules\User\Models\User;
use Illuminate\Validation\ValidationException;

class IsSystemUser
{

     public function __invoke(User $user, Closure $next)
     {

          if ($user->isRoleManagerSystem()) {
               throw ValidationException::withMessages([
                    "user" => $this->getMessage()
               ]);
          }

          return $next($user);
     }

     private function getMessage(): string
     {
          return "کاربر سیستمی را نمیتوان حذف نمود";
     }
}
