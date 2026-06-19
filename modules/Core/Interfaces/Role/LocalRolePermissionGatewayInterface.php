<?php

namespace Modules\Core\Interfaces\Role;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

interface LocalRolePermissionGatewayInterface
{
    public function getUserIdsByDepartment(int $departmentId): array;

    public function existsUserForDepartment(int $userId, int $departmentId): bool;

    public function roleFactory(): Factory;

    public function userDepartmentRoleFactory(): Factory;

    public function validationCreateFirstNewUserForTheDepartment(int $departmentId, int $roleId, ?int $managerId): array;

    public function checkRoleManagerSystem(int $roleId);

    public function listOnlyGeneralUsersIds(): array;

    public function getDepartmentManagerRole(): Model;

    public function getTeamManagerRole(): Model;

    public function getRoles(): Collection;

    public function getLabelForDepartmentManagerRole(): string;

    public function getLabelForTeamManagerRole(): string;

    public function getDirectManagerId(int $userId, int $departmentId): int;

    public function getRoleUser(?int $userId = null): Collection;

    public function findRoleIdByUserDepartment(int $userId, int $departmentId): ?int;

    public function existsUserForRole(int $roleId, ?int $ignoreUserId = null): bool;

    public function getUserDepartmentByIdUser(int $userId);

    public function getUserIdsByRole(int $roleId): array;
    public function getUsersByRole(int $roleId): Collection;
    public function isEmptyDepartment(int $departmentId): bool;
}
