<?php

namespace Modules\RolePermission\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\RolePermission\Http\Requests\UserAttachDepartmentRequest;
use Modules\RolePermission\Http\Resources\RoleResource;
use Modules\RolePermission\Services\DepartmentAllowedRoleService;
use Modules\RolePermission\Http\Requests\DepartmentAllowedRole\SyncRequest;
use Throwable;


class DepartmentAllowedRoleController extends BaseController
{
    public function __construct(
        protected DepartmentAllowedRoleService $service
    )
    {
    }

    public function sync(SyncRequest $request)
    {
        $this->service->syncRolesToDepartments(
            $request->validated('departments'),
            $request->validated('roles'),
        );

        return $this->success(
            null,
            message: "sync data was success"
        );
    }

    public function getRoles(Request $request, int|string $departmentId)
    {
        $roles = $this->service->getRolesByDepartment(
            $departmentId
        );
        return $this->success(
            RoleResource::collection($roles)
        );
    }
}
