<?php

namespace Modules\SimCharge\Http\Rules;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\SimCharge\Services\AssignmentService;

class SimChargeRelatedToUser implements ValidationRule
{

     private $userId;

     public function __construct($userId = null)
     {
          $this->userId = $userId ?? Auth::id();
     }

     public function validate(string $attribute, mixed $value, Closure $fail): void
     {

          if ($this->simChargeValid($value)) return;

          $fail("کارت شارژ انتخابی معتبر نیست");
     }

     private function simChargeValid($id): bool
     {
          $service = app(AssignmentService::class);

          return $service->simChargeRelatedToUser($id, $this->userId);
     }
}
