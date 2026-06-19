<?php

namespace Modules\RolePermission\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\RolePermission\Repositories\DepartmentAllowedRoleRepository;

class DepartmentAllowedRoleService
{

    public function __construct(
        private DepartmentAllowedRoleRepository $repository,
        private RoleService $roleService,
    ) {}

    public function syncRolesToDepartments(array $departmentIds, array $roleIds)
    {
        DB::beginTransaction();
        try {
            $this->repository->sync($departmentIds, $roleIds);

            DB::commit();
            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getRolesByDepartment($departmentId)
    {
        $departmentAllowedRoleIds = $this->repository
            ->where('department_id', $departmentId)
            ->get()
            ->pluck('role_id');


        return $this->roleService->get($departmentAllowedRoleIds->toArray());
    }
}
