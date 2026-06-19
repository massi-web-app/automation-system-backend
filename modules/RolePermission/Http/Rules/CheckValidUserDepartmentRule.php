<?php

namespace Modules\RolePermission\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\RolePermission\Services\UserDepartmentRoleService;
use Modules\RolePermission\Repositories\DepartmentAllowedRoleRepository;

class CheckValidUserDepartmentRule implements ValidationRule
{
    public function __construct(
        protected mixed $departmentId,
        protected mixed $userId,
    ) {}


    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        // Check manager role uniqueness
        if ($this->hasDuplicateManagerRole($value)) {
            $fail("از نقش های مدیر کل و مدیر دپارتمان فقط یکبار میشود در هر دپارتمان استفاده کرد");
            return;
        }


        if ($this->notExistsInAllowedRole($value)) {
            $fail("نقشی که شما برای این دپارتمان در نظر گرفتید معتبر نیست لطفا نقش های دپارتمان مورد نظر را بررسی کنید");
        }
    }

    private function notExistsInAllowedRole($roleId): bool
    {
        return !(app((DepartmentAllowedRoleRepository::class))
            ->existsRoleInDepartment($this->departmentId, $roleId));
    }

    private function hasDuplicateManagerRole($roleId): bool
    {
        return (app(UserDepartmentRoleService::class)
            ->hasDuplicateManagerRole($this->departmentId, $roleId));
    }
}
