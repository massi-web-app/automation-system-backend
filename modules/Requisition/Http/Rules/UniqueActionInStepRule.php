<?php

namespace Modules\Requisition\Http\Rules;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Requisition\Service\RequisitionAction\RequisitionActionService;


class UniqueActionInStepRule implements ValidationRule
{

     public function __construct(
          private mixed $templateId,
          private mixed $stepId,
     ) {}


     public function validate(string $attribute, mixed $value, Closure $fail): void
     {

          if ($this->isNullParameters()) return;

          if ($this->existsActionType($value)) {
               $fail('این نوع گزینه برای این مرحله از قبل وجود دارد');
          }
     }

     private function isNullParameters()
     {
          return is_null($this->stepId) || is_null($this->templateId);
     }

     private function existsActionType($actionTypeId)
     {
          $actionService = app(RequisitionActionService::class);

          return $actionService->existsStepActionForType(
               $actionTypeId,
               $this->templateId,
               $this->stepId
          );
     }
}
