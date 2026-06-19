<?php

namespace Modules\Core\Interfaces\Department;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;

interface LocalDepartmentGatewayInterface
{


    public function departmentFactory(): Factory;

    public function manager(int $departmentId): Model;

    public function findDepartmentByIds(array $departmentIds);

    public function exitsDepartment(mixed $departmentId): bool;
    public function getAll(): Collection;
    public function getWithFilter(array $filters): Collection;
}
