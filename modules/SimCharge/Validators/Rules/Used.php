<?php

namespace Modules\SimCharge\Validators\Rules;

use Closure;
use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Validators\Exceptions\UsedException;

class Used
{

     public function __invoke(SimCharge $simCharge, Closure $next)
     {
          if ($simCharge->isUsed()) {
               throw new UsedException();
          }

          return $next($simCharge);
     }
}
