<?php

namespace Modules\RolePermission\Gateway;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\RolePermission\Models\Role;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Services\RoleService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\RolePermission\Models\UserDepartmentRole;
use Modules\RolePermission\Traits\RoleValidationTrait;
use Modules\RolePermission\Services\UserDepartmentRoleService;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class RolePermissionGateway implements RolePermissionGatewayInterface
{
    use RoleValidationTrait;

    public function __construct(
        protected UserDepartmentRoleService $userDepartmentRoleService,
        protected RoleService               $roleService,
    ) {}

    /**
     * Get user IDs by department
     */
    public function getUserIdsByDepartment(int $departmentId): array
    {
        return $this->userDepartmentRoleService
            ->getByDepartment($departmentId)
            ->pluck('user_id')
            ->toArray();
    }

    /**
     * Check if user exists for department
     */
    public function existsUserForDepartment(int $userId, int $departmentId): bool
    {
        return $this->userDepartmentRoleService->existsUserForDepartment($userId, $departmentId);
    }

    /**
     * Get UserDepartmentRole factory
     */
    public function userDepartmentRoleFactory(): Factory
    {
        return UserDepartmentRole::factory();
    }

    /**
     * Get Role factory
     */
    public function roleFactory(): Factory
    {
        return Role::factory();
    }

    /**
     * Validate creation of first new user for department
     */
    public function validationCreateFirstNewUserForTheDepartment(
        int  $departmentId,
        int  $roleId,
        ?int $managerId = null
    ): array {
        $departmentUsers = $this->getDepartmentUsersWithRoles($departmentId);

        $role = $this->roleService->getRoleId($roleId);
        if (!$role) {
            return $this->createErrorResponse('نقش مورد نظر یافت نشد');
        }

        if ($this->isDepartmentEmpty($departmentUsers)) {
            return $this->validateFirstUserRole($roleId);
        }

        if ($this->isManagerRole($roleId)) {
            return $this->validateManagerRoleUniqueness($departmentUsers, $roleId);
        }

        return $this->validateNonManagerRole($departmentUsers, $managerId);
    }

    /**
     * Check if role is department manager
     */
    public function checkRoleManagerSystem(int $roleId): bool
    {
        return SystemRole::ManagerDepartment->value === $roleId;
    }

    /**
     * Get department users with roles for better performance
     */
    private function getDepartmentUsersWithRoles(int $departmentId): \Illuminate\Support\Collection
    {
        return $this->roleService->getUsersCountByDepartmentAndRole($departmentId);
    }

    public function listOnlyGeneralUsersIds(): array
    {
        return $this->roleService->listOnlyGeneralSystem()->pluck('user_id', 'user_id')->toArray();
    }

    public function getDepartmentManagerRole(): Model
    {
        return $this->roleService->getDepartmentManagerRole();
    }

    public function getTeamManagerRole(): Model
    {
        return $this->roleService->getTeamManagerRole();
    }

    public function getRoles(): Collection
    {
        return $this->roleService->getAll();
    }

    public function getLabelForDepartmentManagerRole(): string
    {
        return (SystemRole::ManagerDepartment)->label();
    }

    public function getLabelForTeamManagerRole(): string
    {
        return (SystemRole::TeamManager)->label();
    }

    public function getDirectManagerId(int $userId, int $departmentId): int
    {
        return $this->userDepartmentRoleService->getDirectManager($userId, $departmentId);
    }

    public function getRoleUser(?int $userId = null): Collection
    {
        if (is_null($userId)) $userId = Auth::id();

        return $this->roleService->getRoleFor($userId);
    }

    public function findRoleIdByUserDepartment(int $userId, int $departmentId): ?int
    {
        $userDepartmentRole = $this->userDepartmentRoleService->findByUserDepartment($userId, $departmentId);
        return $userDepartmentRole?->role_id;
    }

    public function existsUserForRole(int $roleId, ?int $ignoreUserId = null): bool
    {
        return $this->userDepartmentRoleService
            ->existsUserForRole($roleId, $ignoreUserId);
    }

    /**
     * @param int $userId
     * @return \Illuminate\Support\Collection
     */
    public function getUserDepartmentByIdUser(int $userId): \Illuminate\Support\Collection
    {
        return $this->userDepartmentRoleService->getUserDepartment($userId);
    }

    public function getUserIdsByRole(int $roleId): array
    {
        return $this->userDepartmentRoleService->getByRole($roleId)
            ->pluck('user_id')
            ->toArray();
    }

    public function getUsersByRole(int $roleId): Collection
    {
        $userRoles = $this->userDepartmentRoleService->getByRoleWithUser($roleId);
        return $userRoles->pluck('user');
    }

    public function isEmptyDepartment(int $departmentId): bool
    {
        return !$this->userDepartmentRoleService->existsAnyUserForDepartment($departmentId);
    }
}
