<?php

namespace Modules\RolePermission\Services;

use Illuminate\Support\Facades\DB;
use Modules\RolePermission\Repositories\DepartmentAllowedRoleRepository;
use Modules\RolePermission\Repositories\UserDepartmentRoles\UserDepartmentRoleRepository;

class UserDepartmentService
{

    public function __construct(
        protected UserDepartmentRoleRepository    $userDepartmentRoleRepository,
        protected DepartmentAllowedRoleRepository $departmentAllowedRoleRepository
    ) {}

    public function assignUsersToDepartments(array $data)
    {
        DB::beginTransaction();

        $userDepRole = $this->userDepartmentRoleRepository->create([
            'department_id' => $data['department_id'],
            'role_id' => $data['role_id'],
            'user_id' => $data['user_id'],
            'is_main_department' => false,
            'manager_id' => $data['manager_id'] ?? null,
        ]);

        if ($userDepRole->role->isDepartmentManager()) {
            $userDepRole->department()->update([
                'manager_id' => $userDepRole->user_id
            ]);
        }

        DB::commit();
    }

    public function changeDepartment(int $userId, int $departmentId, array $data)
    {
        return $this->userDepartmentRoleRepository
            ->whereUser($userId)
            ->whereDepartment($departmentId)
            ->updateFromQuery($data);
    }
}
