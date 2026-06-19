<?php

namespace Modules\User\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\User\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Modules\User\Repositories\UserRepository;
use LaravelIdea\Helper\Modules\User\Models\_IH_User_QB;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;

class UserService
{
    public function __construct(
        protected UserRepository                 $userRepository,
        protected RolePermissionGatewayInterface $rolePermission,
        protected DepartmentGatewayInterface     $departmentGateway,
    ) {}

    public function list(): array
    {
        return User::select('id', 'name')->get()->toArray();
    }

    public function findById(string $id): ?array
    {
        $user = User::find($id);
        return $user ? $user->only(['id', 'name']) : null;
    }

    public function create(array $data)
    {
        return $this->userRepository->create($data);
    }

    public function listOnlySystem($status, ?string $search = null): _IH_User_QB|Builder
    {
        return $this->userRepository->listOnlySystem($status, $search);
    }

    public function changeStatus(User $user, string $status): User
    {

        return $this->userRepository->updateState($user, $status);
    }

    public function listAllUsersOfTheDepartment(int $departmentId)
    {
        try {
            $users = $this->rolePermission->getUserIdsByDepartment($departmentId);
            return $this->userRepository->listUsersOfTheDepartments($users);
        } catch (\Throwable $exception) {
            return false;
        }
    }

    public function update(User $user, array $userUpdatedData): User
    {
        return $this->userRepository->updateUser($user, $userUpdatedData);
    }

    public function existsDepartmentMangerForUsers(array $userIds): bool
    {
        return $this->userRepository->containsNullManagerId($userIds);
    }

    public function getDepartmentUsersWithRole(int $departmentId)
    {
        return $this->userRepository->getDepartmentUsers($departmentId);
    }

    public function listOnlyGeneralSystem(): \Illuminate\Database\Eloquent\Collection
    {
        $userGeneralIds = $this->rolePermission->listOnlyGeneralUsersIds();
        return $this->userRepository->listUserByIds($userGeneralIds);
    }

    public function allWithColleague()
    {
        return $this->userRepository->allWithColleague();
    }

    public function userInfo(): Model
    {
        $user = Auth::user();

        $departmentIds = $this->rolePermission->getUserDepartmentByIdUser($user->id)
            ->pluck('department_id', 'department_id')->toArray();

        $userDepartments = $this->departmentGateway->findDepartmentByIds($departmentIds);

        return $user->setRelation('userDepartments', $userDepartments);

        // return [
        //     'user' => $user,
        //     'user_department' => $userDepartment,
        // ];
    }

    public function exists(mixed $id): bool
    {
        return $this->userRepository->whereKeyExists($id);
    }

    public function getTrashed(): Collection
    {
        return $this->userRepository->getTrashed();
    }
}
