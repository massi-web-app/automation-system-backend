<?php

namespace Modules\Requisition\Validators\RequisitionAccess\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Models\RequisitionAccess;
use Modules\Requisition\Models\RequisitionTemplate;

class CheckChildForType
{

     public function __invoke(AccessValidatorDTO $data, Closure $next)
     {

          if (!$data->isAllTarget()) return $next($data);

          $templates = RequisitionTemplate::where('requisition_type_id', $data->resource->id)
               ->pluck('id')
               ->toArray();

          $query = RequisitionAccess::query()
               ->where('resource_type', 'requisition_template')
               ->whereIn('resource_id', $templates)
               ->exists();


          if ($query) {
               throw ValidationException::withMessages([
                    "resource" => "بخاطر داشتن دسترسی در الگو‌ها ، امکان ثبت دسترسی کل وجود ندارد"
               ]);
          }

          return $next($data);
     }
}
