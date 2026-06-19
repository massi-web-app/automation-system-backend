<?php

namespace Modules\Requisition\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Requisition\Repositories\RequisitionStep\RequisitionStepRepository;

class UniqueStrategyForApprover implements ValidationRule
{

     public function __construct(
          private mixed $approverId,
          private mixed $approverType,
     ) {}


     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          $step = $this->findStep($value);

          if (is_null($step)) return;

          $fail("استراتژی `$step->title_strategy` برای این تصمیم گیرنده یکبار تعریف شده است");
     }

     private function findStep($strategyId)
     {
          $stepRepository = app(RequisitionStepRepository::class);


          return $stepRepository->withStrategy()
               ->whereStrategy($strategyId)
               ->whereApprover($this->approverId, $this->approverType)
               ->first();
     }
}
