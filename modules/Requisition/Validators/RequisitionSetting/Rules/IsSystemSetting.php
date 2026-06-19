<?php

namespace Modules\Requisition\Validators\RequisitionSetting\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionSetting;

class IsSystemSetting
{

     public function __invoke(RequisitionSetting $setting, Closure $next)
     {
          if ($setting->isAlways()) {
               throw ValidationException::withMessages([
                    "setting" => "تنظیمات سیستمی قابل ویرایش یا حذف نمی باشند"
               ]);
          }

          return $next($setting);
     }
}
