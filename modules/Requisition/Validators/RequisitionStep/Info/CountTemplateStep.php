<?php

namespace Modules\Requisition\Validators\RequisitionStep\Info;

use Closure;
use Modules\Requisition\DTOs\StepDeletionInfoDTO;

class CountTemplateStep
{

     public function __invoke(StepDeletionInfoDTO $data, Closure $next)
     {
          $count = $data->step->templateSteps()->count();


          if ($count) {
               $data->result->addWarning(
                    'template_step',
                    "این مرحله در {$count} الگو استفاده شده است"
               );
          }

          return $next($data);
     }
}
