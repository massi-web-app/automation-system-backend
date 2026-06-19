<?php

namespace Modules\Requisition\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;
use Modules\Requisition\Service\RequisitionAccess\RequisitionAccessService;
use Modules\Requisition\Service\Template\RequisitionTemplateService;

class AccessibleInTemplate implements ValidationRule
{
     private $accessService;
     private $templateService;

     public function __construct(
          private mixed $departmentId,
     ) {
          $this->accessService = app(RequisitionAccessService::class);
          $this->templateService = app(RequisitionTemplateService::class);
     }


     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          if (is_null($this->departmentId)) return;

          if ($this->isTemplateValid($value)) return;

          $fail($this->makeMessage('invalid_template'));
     }

     private function makeMessage(string $keyMessage): string
     {
          return trans('requisitions::validation.access.' . $keyMessage);
     }

     private function isTemplateValid($templateId)
     {

          $user = Auth::user();

          $userDepartmentRole = $user->firstUserDepartmentRole($this->departmentId);
          $template = $this->templateService->find($templateId);

          return $this->accessService->isAccessValidByTemplateOrType(
               $template->id,
               $template->requisition_type_id,
               $userDepartmentRole
          );
     }
}
