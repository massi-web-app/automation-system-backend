<?php

namespace Modules\User\Validators\Colleague\Rules;

use Closure;
use Modules\User\Models\Colleague;
use Illuminate\Validation\ValidationException;


class MustBeColleague
{
     public function __construct() {}

     public function __invoke(Colleague $colleague, Closure $next)
     {
          if ($colleague->user_id) {
               throw ValidationException::withMessages([
                    "colleague" => $this->getMessage()
               ]);
          }

          return $next($colleague);
     }

     private function getMessage(): string
     {
          return "همکار مورد نظر یافت نشد";
     }
}
