<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Core\Controllers\BaseController;
use Modules\Core\DTOs\UserDepartmentRoleDTO;
use Modules\Core\Events\SetManagerForTheDepartmentEvent;
use Modules\Core\Events\UserCreateAndUpdateEvent;
use Modules\Department\Models\Department;
use Modules\User\Actions\AnalyticsAction;
use Modules\User\Actions\DestroyUserAction;
use Modules\User\Actions\RestoreUserAction;
use Modules\User\Http\Requests\User\ChangePasswordRequest;
use Modules\User\Http\Requests\User\ChangeStatusUserRequest;
use Modules\User\Http\Requests\User\CreateNewUserRequest;
use Modules\User\Http\Requests\User\GetListAllUsersRequest;
use Modules\User\Http\Requests\User\RestoreRequest;
use Modules\User\Http\Requests\User\UpdateUserRequest;
use Modules\User\Http\Resources\Analytics\AnalyticsResource;
use Modules\User\Http\Resources\User\ListOfUsersManagerSystemResource;
use Modules\User\Http\Resources\User\ListOfUsersTheDepartmentResource;
use Modules\User\Http\Resources\User\UserOnlySystemResource;
use Modules\User\Http\Resources\User\UserTrashedResource;
use Modules\User\Http\Resources\User\UserWithDepartmentsResource;
use Modules\User\Models\User;
use Modules\User\Services\ColleagueService;
use Modules\User\Services\Hierarchy\UserHierarchyService;
use Modules\User\Services\UserService;
use Throwable;

final class UserController extends BaseController
{

    public function __construct(
        protected UserService          $userService,
        protected ColleagueService     $colleagueService,
        protected UserHierarchyService $userHierarchyService,
    ) {}


    public function getUserInfo()
    {
        try {

            $userInfoResult = $this->userService->userInfo();

            return $this->success(new UserWithDepartmentsResource($userInfoResult), 'list of user department');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }


    public function listOnlySystem(GetListAllUsersRequest $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 10);
            $isActive = filter_var(request()->query('status', true), FILTER_VALIDATE_BOOLEAN);

            $search = $request->query('s', null);

            $users = $this->userService
                ->listOnlySystem($isActive, $search)
                ->with('colleague')
                ->paginate($perPage)
                ->withQueryString();

            return $this->paginatedResource(
                UserOnlySystemResource::collection($users),
                'System users retrieved successfully'
            );
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function listAllUsersTheDepartment(int $departmentId): JsonResponse
    {
        $users = $this->userHierarchyService->getUserByDepartment($departmentId);

        if (!$users) {
            return $this->success([], "No Users Found For This Department");
        }

        return $this->success(
            ListOfUsersTheDepartmentResource::collection($users),
            'list users of the department'
        );
    }

    public function create(CreateNewUserRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $dataValidated = $request->validated();

            $userData = $dataValidated['user'];

            $colleagueData = $dataValidated['colleague'];

            $userCreated = $this->userService->create($userData);

            $userCreated->colleague()->create($colleagueData);

            $userDepartmentRoleDto = new UserDepartmentRoleDTO(
                $userCreated->id,
                $userData['role_id'],
                $userData['department_id'],
                $userData['manager_id'],
                $userData['is_main_department']
            );

            UserCreateAndUpdateEvent::dispatch($userDepartmentRoleDto);

            event(new SetManagerForTheDepartmentEvent([
                'department_id' => $userData['department_id'],
                'role_id' => $userData['role_id'],
                'manager_id_for_the_department' => $userCreated->id
            ]));

            DB::commit();


            return $this->success(null, 'User Created Successfully', 201);
        } catch (Throwable $exception) {
            DB::rollBack();
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function changeStatus(User $user, ChangeStatusUserRequest $request): JsonResponse
    {
        try {
            $this->userService->changeStatus($user, $request->get('status'));

            return $this->success(null, 'User Status Changed Successfully', 200);
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }


    public function updateUser(User $user, UpdateUserRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $userValidated = $request->validated('user');

            $colleagueData = $request->validated('colleague');

            $userUpdated = $this->userService->update($user, $userValidated);

            //update info user in table colleague
            $user->colleague->update($colleagueData);

            $userDepartmentRoleDto = new UserDepartmentRoleDTO(
                $userUpdated->id,
                $userValidated['role_id'],
                $userValidated['department_id'],
                $userValidated['manager_id'],
                $userValidated['is_main_department'],
            );

            UserCreateAndUpdateEvent::dispatch($userDepartmentRoleDto);

            DB::commit();
            return $this->success(null, 'User Updated Successfully', 200);
        } catch (Throwable $exception) {
            DB::rollBack();
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function getCurrentUser(Request $request): JsonResponse
    {
        $user = $request->user();
        return $this->success(new UserOnlySystemResource($user->load('colleague')));
    }


    public function listOnlyGeneralSystem()
    {
        try {

            $listUserGeneralSystem = $this->userService->listOnlyGeneralSystem();

            return $this->success(ListOfUsersManagerSystemResource::collection($listUserGeneralSystem), 'list of manage users the system');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function destroy(User $user, DestroyUserAction $action)
    {
        $action->execute($user);

        return $this->success(null, 'delete user successful');
    }

    public function myAnalytics(AnalyticsAction $action)
    {

        $data = $action->execute(Auth::user());

        return $this->success(new AnalyticsResource($data));
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = Auth::user();

        if (!Hash::check($request->validated('current_password'), $user->password)) {
            return $this->error("رمز فعلی اشتباه است");
        }

        $user->update([
            'password' => $request->validated('new_password')
        ]);

        return $this->success(null, "رمز با موفقیت تغییر یافت");
    }

    public function trashed()
    {
        $users = $this->userService->getTrashed();

        return $this->success(UserTrashedResource::collection($users));
    }

    public function restore(User $userTrashed, RestoreRequest $request, RestoreUserAction $action)
    {
        $action->execute($userTrashed, $request->validated());
        return $this->success(null, 'restore success');
    }

    public function detachFromDepartment(User $user, Department $department)
    {
        $user->departments()->detach($department->id);

        return $this->success(null, 'detach success');
    }
}
