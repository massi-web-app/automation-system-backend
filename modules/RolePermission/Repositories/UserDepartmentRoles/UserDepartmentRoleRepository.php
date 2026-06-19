<?php

namespace Modules\RolePermission\Repositories\UserDepartmentRoles;

use Modules\RolePermission\Models\UserDepartmentRole;
use Modules\RolePermission\Repositories\AbstractRepository;

class UserDepartmentRoleRepository extends AbstractRepository
{

    public function __construct(UserDepartmentRole $userDepartmentRole)
    {
        parent::__construct($userDepartmentRole);
    }

    public function existsUserForDepartment(int $userId, int $departmentId)
    {
        return $this->model->where('department_id', $departmentId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function checkIsValidUser(int $departmentId)
    {
        return $this->model
            ->where('department_id', $departmentId);
    }

    public function existsData(int $userId, int $departmentId, int $roleId)
    {
        return $this->model->where('department_id', $departmentId)
            ->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->exists();
    }

    public function createOrUpdate(int $userId, int $departmentId, int $roleId, bool $is_main_department, ?int $managerId)
    {
        return $this->model->updateOrCreate(
            [
                'user_id' => $userId,
                'department_id' => $departmentId,
            ],
            [
                'role_id' => $roleId,
                'manager_id' => $managerId,
                'is_main_department' => $is_main_department
            ]
        );
    }

    public function whereDepartment(int $departmentId)
    {
        $this->query->where('department_id', $departmentId);
        return $this;
    }

    public function whereRole(int $roleId)
    {
        $this->query->where('role_id', $roleId);
        return $this;
    }

    public function whereUser(int $userId): static
    {
        $this->query->where('user_id', $userId);
        return $this;
    }

    public function delete(?UserDepartmentRole $model = null): int
    {
        return is_null($model) ?
            $this->query->delete() :
            $model->delete();
    }

    public function updateFromQuery(array $data)
    {
        $result = $this->query->update($data);
        $this->resetQuery();
        return $result;
    }

    public function whereHasUniqueManagerRole(): static
    {
        $this->query->whereHas(
            'role',
            fn($query) => $query->uniqueManagerRole()
        );
        return $this;
    }

    public function forceDelete(?UserDepartmentRole $model = null): int
    {
        return is_null($model) ?
            $this->query->forceDelete() :
            $model->forceDelete();
    }
}
