<?php

namespace Modules\RolePermission\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Modules\RolePermission\Models\Role;
use Modules\Core\Controllers\BaseController;
use Modules\RolePermission\Services\RoleService;
use Modules\RolePermission\Http\Resources\RoleResource;
use Modules\RolePermission\Http\Requests\StoreRoleRequest;
use Modules\RolePermission\Http\Requests\DeleteRoleRequest;
use Modules\RolePermission\Http\Requests\UpdateRoleRequest;
use Modules\RolePermission\Http\Requests\SyncPermissionRequest;

class RoleController extends BaseController
{
    public function __construct(
        protected RoleService $service
    ) {}

    public function index()
    {
        $roles = $this->service->getAll();

        return $this->success(
            RoleResource::collection($roles)
        );
    }

    public function show(Role $role)
    {
        return $this->success(
            new RoleResource($role->load('permissions'))
        );
    }

    public function store(StoreRoleRequest $request)
    {
        $role = $this->service->create($request->validated());

        return $this->success(
            new RoleResource($role),
            code: 201
        );
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $isSuccess = $this->service->update(
            $request->validated(),
            $role
        );

        return $isSuccess ?
            $this->success(null, 'update success') :
            $this->error('update failed');
    }

    public function destroy(DeleteRoleRequest $request, Role $role)
    {
        $isSuccess = $this->service->delete($role);

        return $isSuccess ?
            $this->success(null, 'delete success') :
            $this->error(message: 'delete failed');
    }

    public function syncPermission(SyncPermissionRequest $request, Role $role)
    {
        $this->service->syncPermissions(
            $role,
            $request->validated('permissions')
        );

        return  $this->success(null, 'sync permission success');
    }

    public function grantable()
    {
        $roles = $this->service->getGrantableRoles();

        return $this->success(
            RoleResource::collection($roles)
        );
    }
}
