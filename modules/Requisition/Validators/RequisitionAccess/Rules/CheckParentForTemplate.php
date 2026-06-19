<?php

namespace Modules\Requisition\Validators\RequisitionAccess\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Models\RequisitionAccess;
use Modules\Requisition\Models\RequisitionTemplate;

class CheckParentForTemplate
{

     public function __invoke(AccessValidatorDTO $data, Closure $next)
     {

          $template = RequisitionTemplate::find($data->resource->id);

          $query = RequisitionAccess::query()
               ->where('resource_type', 'requisition_type')
               ->where('resource_id', $template->requisition_type_id)
               ->where('target_type', 'all')
               ->exists();


          if ($query) {
               throw ValidationException::withMessages([
                    "resource" => "زمانی که نوع درخواست الگوی مورد نظر دارای دسترسی کل باشد ، هیچ دسترسی نمیتوان به آن اضافه نمود"
               ]);
          }

          return $next($data);
     }
}
