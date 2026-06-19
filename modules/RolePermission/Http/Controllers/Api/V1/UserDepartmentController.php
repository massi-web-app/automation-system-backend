<?php

namespace Modules\RolePermission\Http\Controllers\Api\V1;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\RolePermission\Http\Requests\AttachUserDepartmentRequest;
use Modules\RolePermission\Http\Requests\DepartmentAllowedRole\ChangeDepartmentRequest;
use Modules\RolePermission\Http\Resources\UserResource;
use Modules\RolePermission\Models\UserDepartmentRole;
use Modules\RolePermission\Services\UserDepartmentService;
use Throwable;

class UserDepartmentController extends BaseController
{
    public function __construct(
        protected UserDepartmentService $userDepartmentService
    ) {}

    public function attach(AttachUserDepartmentRequest $request)
    {
        try {
            $dataValidated = $request->validated();


            $this->userDepartmentService->assignUsersToDepartments($dataValidated);

            return $this->success('', 'successfully attached user department');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function indexUser(UserGatewayInterface $userGateway)
    {
        $users = $userGateway->getUsersWithColleague();

        return $this->success(
            UserResource::collection($users)
        );
    }

    public function changeDepartment(ChangeDepartmentRequest $request)
    {

        $this->userDepartmentService->changeDepartment(
            $request->validated('user_id'),
            $request->validated('from_department_id'),
            $request->safe()->except(['user_id', 'from_department_id'])
        );

        return $this->success(null, 'change department successful');
    }

    public function destroy(UserDepartmentRole $userDepartmentRole)
    {
        $userDepartmentRole->forceDelete();
        return $this->success(null, 'delete successful');
    }
}
