<?php

namespace Modules\Requisition\Validators\RequisitionAccess\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Models\RequisitionAccess;

class UniqueAccess
{

     public function __invoke(AccessValidatorDTO $data, Closure $next)
     {

          $query = RequisitionAccess::query()
               ->where('resource_type', $data->resource->type)
               ->where('resource_id', $data->resource->id)
               ->where('target_type', $data->target->type)
               ->where('target_id', $data->target->id)
               ->exists();


          if ($query) {
               throw ValidationException::withMessages([
                    "resource" => "دسترسی مورد نظر از قبل وجود دارد"
               ]);
          }

          return $next($data);
     }
}
