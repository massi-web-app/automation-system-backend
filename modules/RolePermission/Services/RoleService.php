<?php

namespace Modules\RolePermission\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Modules\RolePermission\Models\Role;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Repositories\RoleRepository;


class RoleService
{

    protected const CACHE_KEY = 'roles_map_id';


    protected array $roleIdsMap = [];

    public function __construct(
        private readonly RoleRepository $repository,
    ) {}

    public function listOnlyGeneralSystem(): \Illuminate\Support\Collection
    {
        return $this->repository->listGeneralUserIds(SystemRole::ManagerDeputyGeneral->value);
    }

    protected function getSystemKeys(): array
    {
        return array_map(fn(SystemRole $r) => $r->value, SystemRole::cases());
    }

    protected function getEnumBySystemKey(string $key): ?SystemRole
    {
        return collect(SystemRole::cases())->first(fn(SystemRole $r) => $r->value === $key);
    }


    public function getRoleId($roleId): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->repository->find($roleId);
    }

    public function isManagerRole(int $roleId): bool
    {
        $managerRoles = [
            SystemRole::ManagerDepartment,
            SystemRole::ManagerDeputyGeneral,
            SystemRole::ManagerGeneral,
        ];

        foreach ($managerRoles as $role) {
            if ($this->getRoleId($role) === $roleId) {
                return true;
            }
        }

        return false;
    }


    public function getAll()
    {
        return $this->repository->get();
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(array $data, $role)
    {
        return $this->repository->update($role, $data);
    }

    public function delete(Role $role): bool
    {
        return $role->delete();
    }

    public function createSystemRoles()
    {
        $this->resetCache();
        $this->repository->upsert($this->getSystemRoles());
    }

    public function get(array $roleId)
    {
        return $this->repository->whereIn('id', $roleId)->get();
    }


    public function findRoleById(int $roleId)
    {
        return $this->repository->find($roleId);
    }

    public function findRoleByName(array $roleName)
    {
        return $this->repository->whereIn('name', $roleName)->get();
    }

    private function resetCache()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    private function getSystemRoles(): array
    {
        return Arr::map(
            SystemRole::values(),
            fn(string $role) => ['name' => $role, 'guard_name' => 'api']
        );
    }

    public function getUsersCountByDepartmentAndRole(int $departmentId): \Illuminate\Support\Collection
    {
        return $this->repository->getListOfUserTheDepartmentBaseOnByDepartmentId($departmentId)->get();
    }

    public function getDepartmentManagerRole()
    {
        return $this->repository->departmentManager()->first();
    }

    public function getTeamManagerRole()
    {
        return $this->repository->teamManager()->first();
    }

    public function getRoleFor(int $userId): Collection
    {
        return $this->repository
            ->whereHasUser($userId)
            ->get();
    }

    public function syncPermissions($role, array $permissionIds): void
    {
        $this->repository->syncPermissions($role, $permissionIds);
    }

    public function getManagerSystem()
    {
        return $this->repository->whereManagerSystem()->first();
    }

    public function getGrantableRoles()
    {
        return $this->repository->whereNotManagerSystem()->get();
    }
}
