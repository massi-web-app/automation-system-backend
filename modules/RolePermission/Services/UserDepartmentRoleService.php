<?php

namespace Modules\RolePermission\Services;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\RolePermission\Repositories\UserDepartmentRoles\UserDepartmentRoleRepository;

class UserDepartmentRoleService
{

    public function __construct(
        private UserDepartmentRoleRepository $repository,
    ) {}

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->repository->where('department_id', $departmentId)->get();
    }

    public function existsUserForDepartment(int $userId, int $departmentId)
    {

        if ($this->repository->existsUserForDepartment($userId, $departmentId)) {
            return true;
        }

        return false;
    }

    public function createOrUpdate(array $data)
    {
        return $this->repository->createOrUpdate(
            $data['user_id'],
            $data['department_id'],
            $data['role_id'],
            $data['is_main_department'],
            $data['manager_id'],
        );
    }

    public function getDirectManager(int $userId, int $departmentId)
    {
        return $this->repository
            ->where('user_id', $userId)
            ->where('department_id', $departmentId)
            ->value('manager_id');
    }

    public function findByUserDepartment(int $userId, int $departmentId): ?Model
    {
        return $this->repository
            ->where('user_id', $userId)
            ->where('department_id', $departmentId)
            ->first();
    }

    public function existsUserForRole(int $roleId, ?int $ignoreUserId): bool
    {
        $query = $this->repository->where('role_id', $roleId);

        if (!is_null($ignoreUserId)) {
            $query->whereNot('user_id', $ignoreUserId);
        }

        return $query->exists();
    }

    public function getUserDepartment(int $userId): Collection
    {
        return $this->repository->where('user_id', $userId)->get();
    }

    public function getByRole(int $roleId): Collection
    {
        return $this->repository->where('role_id', $roleId)->get();
    }

    public function getByRoleWithUser(int $roleId): Collection
    {
        return $this->repository->with('user.colleague')
            ->where('role_id', $roleId)->get();
    }

    public function existsAnyUserForDepartment(int $departmentId): bool
    {
        return $this->repository->whereDepartment($departmentId)->exists();
    }

    public function hasDuplicateManagerRole(int $departmentId, int $roleId): bool
    {
        return $this->repository->whereDepartment($departmentId)
            ->whereRole($roleId)
            ->whereHasUniqueManagerRole()
            ->exists();
    }
}
