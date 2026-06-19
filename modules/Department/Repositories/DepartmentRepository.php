<?php

namespace Modules\Department\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Models\Department;


class DepartmentRepository extends AbstractRepository
{

    public function __construct(Department $department)
    {
        parent::__construct($department);
    }

    public function withUsersCount(): static
    {
        $this->query
            ->leftJoin(
                'user_department_roles',
                'departments.id',
                '=',
                'user_department_roles.department_id'
            )
            ->select('departments.*', DB::raw('COUNT(user_department_roles.user_id) as users_count'))
            ->groupBy('departments.id');

        return $this;
    }

    public function filter(array $filters): static
    {
        $this->query->filter($filters);
        return $this;
    }
}
