<?php

namespace Modules\Requisition\Validators\RequisitionSetting\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionSetting;

class HasAccessRelation
{

     public function __invoke(RequisitionSetting $setting, Closure $next)
     {
          if ($setting->accesses()->exists()) {
               throw ValidationException::withMessages([
                    "setting" => "تنظیمات در حال استفاده می‌باشد"
               ]);
          }

          return $next($setting);
     }
}
