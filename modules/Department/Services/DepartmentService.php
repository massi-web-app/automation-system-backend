<?php

namespace Modules\Department\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Repositories\DepartmentRepository;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class DepartmentService
{

    public function __construct(
        private DepartmentRepository $repository,
        protected RolePermissionGatewayInterface $rolePermissionGateway
    ) {}

    public function getAll(): Collection
    {
        return $this->repository
            ->with(['parent', 'children'])
            ->withCount('userDepartments')
            ->get();
    }

    public function getWithFilters($filters): Collection
    {
        return $this->repository
            ->with(['parent', 'children'])
            ->filter($filters)
            ->withUsersCount()
            ->get();
    }

    public function store(array $data): Model
    {
        $data['created_by_id'] = Auth::id();
        return $this->repository->create($data);
    }

    public function update($department, array $data)
    {
        return $this->repository->update($department, $data);
    }

    public function delete($department): bool
    {
        return $this->repository->delete($department);
    }

    public function forceDelete($department): bool
    {
        return $this->repository->forceDelete($department);
    }

    public function setManagerForTheDepartment(array $data): void
    {
        if ($this->rolePermissionGateway->checkRoleManagerSystem($data['role_id'])) {
            $department = $this->repository->find($data['department_id']);
            $this->repository->update($department, ['manager_id' => $data['manager_id_for_the_department']]);
        }
    }

    public function getManager(int $departmentId)
    {
        $department = $this->repository->find($departmentId);
        return $department->manager;
    }


    public function findDepartmentByIds(array $departmentIds): Collection
    {
        return $this->repository->whereIn('id', $departmentIds)->get();
    }

    public function exists(mixed $id): bool
    {
        return $this->repository->whereKey($id)->exists();
    }
}
