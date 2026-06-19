<?php

namespace Modules\Requisition\Validators\RequisitionAccess\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Models\RequisitionAccess;

class CheckAllAccess
{

     public function __invoke(AccessValidatorDTO $data, Closure $next)
     {

          $query = RequisitionAccess::query()
               ->where('resource_type', $data->resource->type)
               ->where('resource_id', $data->resource->id)
               ->where('target_type', 'all')
               ->exists();


          if ($query) {
               throw ValidationException::withMessages([
                    "resource" => "برای آیتم مورد نظر از قبل دسترسی کل وارد شده است"
               ]);
          }

          return $next($data);
     }
}
