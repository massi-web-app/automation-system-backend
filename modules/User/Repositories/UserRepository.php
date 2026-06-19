<?php

namespace Modules\User\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use LaravelIdea\Helper\Modules\User\Models\_IH_User_QB;
use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class UserRepository
{

    public function list(): array
    {
        return User::all()->toArray();
    }

    public function allWithColleague(): Collection
    {
        return User::with('colleague')->get();
    }

    public function findById(string|int $id): ?array
    {
        return User::query()->findOrFail($id)->toArray();
    }

    public function find(int $id): ?array
    {

        return User::query()->find($id)->toArray();
    }

    public function create(array $data)
    {
        return User::query()->create($data);
    }

    public function listOnlySystem($status = true, ?string $search = null): _IH_User_QB|Builder
    {
        $query = User::with('colleague')->has('colleague');

        if ($status) {
            $query->where('status', User::STATUS_ACTIVE);
        } else {
            $query->where('status', User::STATUS_INACTIVE);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('personal_code', 'LIKE', "%{$search}%")
                    ->orWhereHas('colleague', function ($colleagueQuery) use ($search) {
                        $colleagueQuery
                            ->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                            ->orWhereLike('national_code', "%$search%")
                            ->orWhereLike('phone', "%$search%")
                            ->orWhereLike('email', "%$search%");
                    });
            });
        }

        $query->orderBy('id', 'desc');

        return $query;
    }

    public function updateState(User $user, string $status): User
    {
        $user->status = $status;
        $user->save();
        return $user;
    }

    public function listUsersOfTheDepartments(array $userIds)
    {
        return User::with([
            'allSubUsers',
            'colleague',
            'manager',
            'manager.colleague'
        ])
            ->whereIn('id', $userIds)
            ->whereNull('manager_id')
            ->first();
    }

    public function updateUser(User $user, array $userUpdatedData): User
    {

        $user->update($userUpdatedData);
        $user->save();
        return $user;
    }

    public function findByPersonalCode(string|int $personalCode): ?Model
    {
        return User::query()->where('personal_code', $personalCode)->where('status', User::STATUS_ACTIVE)->first();
    }

    public function containsNullManagerId(array $userIds): bool
    {
        $query = User::query();

        $query->whereIn('id', $userIds);

        $query->whereNull('manager_id');

        return $query->exists();
    }

    public function getDepartmentUsers(int $departmentId)
    {
        $query = User::query();

        $query->with(['colleague', 'mainManager', 'mainManager.colleague']);

        $query->join('user_department_roles', 'users.id', '=', 'user_department_roles.user_id');

        $query->join('roles', 'user_department_roles.role_id', '=', 'roles.id');

        $query->where('user_department_roles.department_id', $departmentId);

        $query->select(
            'users.*',
            'roles.id as role_id',
            'roles.name as role_name',
            'user_department_roles.manager_id',
            'user_department_roles.is_main_department'
        );

        return $query->get();
    }

    public function listUserByIds(array $userGeneralIds): EloquentCollection
    {
        return User::query()->with(['colleague'])->whereIn('id', $userGeneralIds)->get();
    }

    public function whereKeyExists(mixed $id): bool
    {
        return User::whereKey($id)->exists();
    }

    public function getTrashedWithDepartmentRole(): EloquentCollection
    {
        return User::with([
            'colleague' => function ($query) {
                $query->withTrashed();
            },
            'departmentRoles' => function ($query) {
                $query->withTrashed()->with(['role', 'department', 'manager.colleague']);
            },
        ])
            ->onlyTrashed()
            ->get();
    }

    public function getTrashed(): EloquentCollection
    {
        return User::with([
            'colleague' => function ($query) {
                $query->withTrashed();
            },
        ])
            ->onlyTrashed()
            ->get();
    }
}
