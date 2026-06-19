<?php

namespace Modules\RolePermission\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\RolePermission\Http\Resources\PermissionGroupResource;
use Modules\RolePermission\Services\PermissionService;

class PermissionController extends BaseController
{

    public function __construct(
        protected PermissionService $service
    ) {}

    public function index(): JsonResponse
    {
        $permissions = $this->service->getWithGroupBy();

        return $this->success(
            PermissionGroupResource::collection($permissions)
        );
    }
}
