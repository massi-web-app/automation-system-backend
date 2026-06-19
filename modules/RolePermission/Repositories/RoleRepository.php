<?php

namespace Modules\RolePermission\Repositories;

use BackedEnum;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Models\Role;
use Illuminate\Database\Eloquent\Builder;

class RoleRepository extends AbstractRepository
{

    public function __construct(Role $role)
    {
        parent::__construct($role);
    }

    public function resolveRoleId(string|int|Role $role): int
    {
        if ($role instanceof Role) {
            return $role->id;
        }

        if (is_numeric($role)) {
            return (int)$role;
        }

        return $this->where('name', $role)->value('id')
            ?? throw new \InvalidArgumentException("Role '$role' not found.");
    }

    public function upsert(array $data): int
    {
        return $this->model->upsert($data, 'name');
    }

    public function roleByUserDepartment(int $userId, int $departmentId)
    {
        $this->query->whereHas(
            'userDepartmentRoles',
            function (Builder $query) use ($userId, $departmentId) {
                $query->where('user_id', $userId)
                    ->where('department_id', $departmentId);
            }
        );
        return $this;
    }


    public function getListOfUserTheDepartmentBaseOnByDepartmentId(int $departmentId): \Illuminate\Database\Query\Builder
    {
        return DB::table('user_department_roles')
            ->where('department_id', $departmentId);
    }

    public function listGeneralUserIds(int $generalRoleId): Collection
    {
        return DB::table('user_department_roles')
            ->where('role_id', $generalRoleId)
            ->get();
    }

    public function departmentManager(): static
    {
        $this->query->where('name', (SystemRole::ManagerDepartment)->label());
        return $this;
    }

    public function teamManager(): static
    {
        $this->query->where('name', (SystemRole::TeamManager)->label());
        return $this;
    }

    public function whereHasUser(int $userId): static
    {
        $this->query->whereHas(
            'userDepartmentRoles',
            fn($q) => $q->where('user_id', $userId)
        );

        return $this;
    }

    public function syncPermissions(Role $role, Mixed $permissions)
    {
        return $role->syncPermissions($permissions);
    }

    public function whereManagerSystem(): static
    {
        $this->query->where('name', SystemRole::ManagerSystem->label());
        return $this;
    }

    public function whereNotManagerSystem(): static
    {
        $this->query->whereNot('name', SystemRole::ManagerSystem->label());
        return $this;
    }
}
