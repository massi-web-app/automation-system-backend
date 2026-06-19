<?php

namespace Modules\RolePermission\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Repositories\UserDepartmentRoles\UserDepartmentRoleRepository;

class CheckValidIsManagerRule implements ValidationRule
{
    private const MANAGER_ROLES = [
        SystemRole::ManagerDeputyGeneral,
        SystemRole::ManagerGeneral,
        SystemRole::ManagerDepartment,
    ];

    public function __construct(
        protected mixed $departmentId,
        protected mixed $roleId,
        protected mixed $userId
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $departmentUsers = $this->getDepartmentUsers();
        $userIds = $departmentUsers->pluck('user_id')->unique()->toArray();
        $roleIds = $departmentUsers->pluck('role_id')->unique()->toArray();

        // Check manager role uniqueness
        if ($this->isManagerRoleAssignment() && $this->hasExistingManagerRoles($roleIds)) {
            $fail("از نقش های مدیر کل و مدیر دپارتمان فقط یکبار میشود در هر دپارتمان استفاده کرد");
            return;
        }

        // Validate manager selection for department
        if (!$this->validateManagerSelection($value, $userIds)) {
            $fail("مدیر کاربر مورد نظر که انتخاب کردید معتبر نمیباشد.");
            return;
        }

        // Check if department has manager for non-manager roles
        // if (!$this->canAddNonManagerRole($value, $roleIds)) {
        //     $fail("برای دپارتمان مورد نظر هنوز مدیر دپارتمان یا مدیر کل مشخص نشده پس شما نمیتواند نقش های دیگر به این دپارتمان اضافه کنید.");
        //     return;
        // }

        // Prevent self-management
        if ($this->isSelfManagement($value)) {
            $fail("کاربر مورد نظر نمیتواند خودش مدیر خودش باشد لطفا دقت فرمایید");
            return;
        }

        // Check duplicate user in department
        if ($this->isDuplicateUser($userIds)) {
            $fail("کاربر مورد نظر نمیتواند مجددا به این دپارتمان اضافه بشود.");
        }
    }

    private function getDepartmentUsers()
    {
        return app(UserDepartmentRoleRepository::class)
            ->checkIsValidUser($this->departmentId)
            ->select('user_id', 'role_id')
            ->get();
    }

    private function isManagerRoleAssignment(): bool
    {
        return in_array($this->roleId, [
            // SystemRole::ManagerDeputyGeneral->value,
            SystemRole::ManagerGeneral->value,
            SystemRole::ManagerDepartment->value
        ]);
    }

    private function hasExistingManagerRoles(array $roleIds): bool
    {
        return !empty(array_intersect($roleIds, [
            // SystemRole::ManagerDeputyGeneral->value,
            SystemRole::ManagerGeneral->value,
            SystemRole::ManagerDepartment->value
        ]));
    }

    private function validateManagerSelection($value, array $userIds): bool
    {
        return !(count($userIds) === 0 && !empty($value));
    }

    private function canAddNonManagerRole($value, array $roleIds): bool
    {
        if (!empty($value) || $this->isManagerRoleAssignment()) {
            return true;
        }

        return $this->hasExistingManagerRoles($roleIds);
    }

    private function isSelfManagement($value): bool
    {
        return $this->userId === $value;
    }

    private function isDuplicateUser(array $userIds): bool
    {
        return in_array($this->userId, $userIds);
    }
}
