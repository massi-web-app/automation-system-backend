<?php

namespace Modules\Requisition\Validators\RequisitionAccess;

use Illuminate\Support\Facades\Pipeline;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Validators\RequisitionAccess\Rules\CheckAllAccess;
use Modules\Requisition\Validators\RequisitionAccess\Rules\CheckChildForType;
use Modules\Requisition\Validators\RequisitionAccess\Rules\CheckParentForTemplate;
use Modules\Requisition\Validators\RequisitionAccess\Rules\UniqueAccess;

class CreationValidator
{
     public function validate(AccessValidatorDTO $data): void
     {
          Pipeline::send($data)
               ->through($this->getRules($data))
               ->thenReturn();
     }

     private function getRules(AccessValidatorDTO $data): array
     {
          return $data->isTemplate() ?
               $this->templateRules() :
               $this->typeRules();
     }

     private function templateRules(): array
     {
          return [
               CheckAllAccess::class,
               UniqueAccess::class,
               CheckParentForTemplate::class,
          ];
     }

     private function typeRules(): array
     {
          return [
               CheckAllAccess::class,
               UniqueAccess::class,
               CheckChildForType::class
          ];
     }
}
