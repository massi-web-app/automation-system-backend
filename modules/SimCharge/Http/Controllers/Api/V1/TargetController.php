<?php

namespace Modules\SimCharge\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\Core\Traits\ApiResponse;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\SimCharge\Http\Resources\Department\DepartmentResource;
use Modules\SimCharge\Http\Resources\User\UserResource;

class TargetController extends Controller
{
    use ApiResponse;

    public function __construct(
        private UserGatewayInterface $userGateway,
        private DepartmentGatewayInterface $departmentGateway,
    ) {}

    public function indexUser(): JsonResponse
    {
        $users = $this->userGateway->getUsersWithColleague();

        return $this->success(
            UserResource::collection($users)
        );
    }

    public function indexDepartment()
    {
        $department = $this->departmentGateway->getAll();

        return $this->success(
            DepartmentResource::collection($department)
        );
    }
}
