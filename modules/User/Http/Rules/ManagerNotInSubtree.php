<?php

namespace Modules\User\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\User\Services\Hierarchy\UserHierarchyService;

class ManagerNotInSubtree implements ValidationRule
{

     private $departmentId;
     private $userId;

     public function __construct(
          int $userId,
          mixed $departmentId,
     ) {
          $this->departmentId = $departmentId;
          $this->userId = $userId;
     }

     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          if ($this->isValidManager($value)) return;

          $fail("مدیر انتخاب شده جز زیر مجموعه فرد می‌باشد");
     }

     private function isValidManager($value): bool
     {
          $service = app(UserHierarchyService::class);

          return !$service->isSubordinateOf($this->userId, $value, $this->departmentId);
     }
}
