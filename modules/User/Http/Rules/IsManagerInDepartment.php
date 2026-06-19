<?php

namespace Modules\User\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\RolePermission\Models\UserDepartmentRole;

class IsManagerInDepartment implements ValidationRule
{

     public function __construct(
          private int $departmentId,
     ) {}

     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          if ($this->existsInDepartment($value)) return;

          $fail("مدیر وارد شده در این دپارتمان نیست");
     }

     private function existsInDepartment($managerId): bool
     {
          return UserDepartmentRole::withTrashed()
               ->where('department_id', $this->departmentId)
               ->where('user_id', $managerId)
               ->exists();
     }
}
