<?php

namespace Modules\SimCharge\Http\Rules;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Contracts\TargetValidator;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\SimCharge\Enums\TargetKindEnum;
use Modules\SimCharge\Services\TargetValidation\DepartmentTargetValidator;
use Modules\SimCharge\Services\TargetValidation\NullTargetValidator;
use Modules\SimCharge\Services\TargetValidation\UserTargetValidator;

class ValidTargetId implements ValidationRule
{

     private ?TargetKindEnum $type;

     public function __construct($targetType)
     {
          $this->type = TargetKindEnum::tryFrom($targetType);
     }

     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          if (is_null($this->type)) return;

          $validator = $this->resolveValidator();

          if (!$validator->validate($value)) {
               $fail("هدف انتخاب شده معتبر نیست");
          }
     }

     private function resolveValidator(): TargetValidator
     {
          return match ($this->type) {

               TargetKindEnum::USER => app(UserTargetValidator::class),
               TargetKindEnum::DEPARTMENT => app(DepartmentTargetValidator::class),
               TargetKindEnum::SELF, TargetKindEnum::OTHER => app(NullTargetValidator::class),

               default => throw new \InvalidArgumentException("Unsupported target type: {$this->type->value}")
          };
     }
}
