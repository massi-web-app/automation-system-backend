<?php

namespace Modules\RolePermission\Traits;

use Illuminate\Support\Collection;
use Modules\RolePermission\Enums\SystemRole;

trait RoleValidationTrait
{
    /**
     * Check if department is empty
     */
    protected function isDepartmentEmpty(Collection $departmentUsers): bool
    {
        return $departmentUsers->isEmpty();
    }

    /**
     * Check if role is a manager role
     */
    protected function isManagerRole(int $roleId): bool
    {
        return in_array($roleId, [
            SystemRole::ManagerDepartment->value,
            SystemRole::ManagerGeneral->value,
            SystemRole::ManagerDeputyGeneral->value,
            SystemRole::SeniorDepartmentManager->value,
        ], true);
    }

    /**
     * Validate first user role (must be manager)
     */
    protected function validateFirstUserRole(int $roleId): array
    {
        if (!$this->isManagerRole($roleId)) {
            return $this->createErrorResponse(
                "اولین نقش انتخاب شده در هر دپارتمان میبایست از بین نقش های : مدیر دپارتمان، مدیر کل ، مدیر ارشد دپارتمان و جانشین مدیر کل باشد"
            );
        }

        return $this->createSuccessResponse();
    }

    /**
     * Validate manager role uniqueness
     */
    protected function validateManagerRoleUniqueness(Collection $departmentUsers, int $roleId): array
    {
        $existingManagersCount = $departmentUsers
            ->where('role_id', $roleId)
            ->count();

        if ($existingManagersCount >= 1) {
            return $this->createErrorResponse(
                'شما نمیتوانید این نقش رو مجددا در این دپارتمان انتخاب کنید'
            );
        }

        return $this->createSuccessResponse();
    }

    /**
     * Validate non-manager role assignment
     */
    protected function validateNonManagerRole(Collection $departmentUsers, ?int $managerId): array
    {
        if (is_null($managerId)) {
            return $this->createErrorResponse(
                'کاربر گرامی شما نمیتوانید  فیلد مدیر مستقیم برای این نقش را خالی بگذارید'
            );
        }

        $departmentUserIds = $departmentUsers->pluck('user_id')->toArray();

        if (!in_array($managerId, $departmentUserIds, true)) {
            return $this->createErrorResponse(
                'کاربر گرامی انتخاب مدیر مستقیم در این حالت معتبر نمیباشد.'
            );
        }

        return $this->createSuccessResponse();
    }

    /**
     * Get manager roles array
     */
    protected function getManagerRoles(): array
    {
        return [
            SystemRole::ManagerSystem->value,
            SystemRole::ManagerDepartment->value,
            SystemRole::ManagerGeneral->value,
            SystemRole::ManagerDeputyGeneral->value,
            SystemRole::SeniorDepartmentManager->value,
        ];
    }

    /**
     * Check if user has manager role in department
     */
    protected function hasManagerRoleInDepartment(Collection $departmentUsers, int $userId): bool
    {
        $managerRoles = $this->getManagerRoles();

        return $departmentUsers
            ->where('user_id', $userId)
            ->whereIn('role_id', $managerRoles)
            ->isNotEmpty();
    }

    /**
     * Get users by role in department
     */
    protected function getUsersByRoleInDepartment(Collection $departmentUsers, int $roleId): Collection
    {
        return $departmentUsers->where('role_id', $roleId);
    }

    /**
     * Create standardized error response
     */
    protected function createErrorResponse(string $message): array
    {
        return [
            'status' => false,
            'message' => $message
        ];
    }

    /**
     * Create standardized success response
     */
    protected function createSuccessResponse(string $message = 'continue'): array
    {
        return [
            'status' => true,
            'message' => $message
        ];
    }

    /**
     * Validate role permissions
     */
    protected function validateRolePermissions(int $currentUserRoleId, int $targetRoleId): bool
    {
        $managerRoles = $this->getManagerRoles();

        // Managers can assign any role
        if (in_array($currentUserRoleId, $managerRoles, true)) {
            return true;
        }

        // Non-managers cannot assign manager roles
        return !in_array($targetRoleId, $managerRoles, true);
    }

    /**
     * Get role hierarchy level
     */
    protected function getRoleHierarchyLevel(int $roleId): int
    {
        return match ($roleId) {
            SystemRole::ManagerGeneral->value => 1,
            SystemRole::ManagerDepartment->value => 2,
            default => 3
        };
    }

    /**
     * Check if role can manage another role
     */
    protected function canManageRole(int $managerRoleId, int $targetRoleId): bool
    {
        $managerLevel = $this->getRoleHierarchyLevel($managerRoleId);
        $targetLevel = $this->getRoleHierarchyLevel($targetRoleId);

        return $managerLevel < $targetLevel;
    }
}
