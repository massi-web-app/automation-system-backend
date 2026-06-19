<?php

namespace Modules\User\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\RolePermission\Models\UserDepartmentRole;

class DepartmentBelongsToUser implements ValidationRule
{

     public function __construct(
          private int $userId,
     ) {}

     public function validate(string $attribute, mixed $value, Closure $fail): void
     {
          if ($this->existsInUserRole($value)) return;

          $fail("دپارتمان وارد شده صحیح نیست");
     }

     private function existsInUserRole($departmentId): bool
     {
          return UserDepartmentRole::withTrashed()
               ->where('department_id', $departmentId)
               ->where('user_id', $this->userId)
               ->exists();
     }
}
