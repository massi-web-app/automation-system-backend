<?php

namespace Modules\Department\Gateway;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Models\Department;
use Modules\Department\Services\DepartmentService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;

class DepartmentGateway implements DepartmentGatewayInterface
{
     public function __construct(
          protected DepartmentService $departmentService,
     ) {}

     public function departmentFactory(): Factory
     {
          return Department::factory();
     }

     public function manager(int $departmentId): Model
     {
          return $this->departmentService->getManager($departmentId);
     }


     public function findDepartmentByIds(array $departmentIds): Collection
     {
          return $this->departmentService->findDepartmentByIds($departmentIds);
     }

     public function exitsDepartment(mixed $departmentId): bool
     {
          return $this->departmentService->exists($departmentId);
     }

     public function getAll(): EloquentCollection
     {
          return $this->departmentService->getAll();
     }

     public function getWithFilter(array $filters): EloquentCollection
     {
          return $this->departmentService->getWithFilters($filters);
     }
}
