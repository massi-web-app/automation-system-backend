<?php

namespace Modules\RolePermission\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\RolePermission\Models\DepartmentAllowedRole;

class DepartmentAllowedRoleRepository extends AbstractRepository
{

    public function __construct(DepartmentAllowedRole $departmentAllowedRole)
    {
        parent::__construct($departmentAllowedRole);
    }

    public function sync(array $departmentIds, array $roleIds)
    {
        $newCombinations = $this->generateCombinations($departmentIds, $roleIds);
        $existingCombinations = $this->getExistingCombinations($departmentIds, $roleIds);

        [$toInsert, $toDelete] = $this->calculateDiffs($newCombinations, $existingCombinations);

        $this->deleteCombinations($toDelete);
        $this->insertCombinations($toInsert);
    }


    public function existsRoleInDepartment(int $departmentId, int $roleId)
    {
        return $this->model
            ->where('department_id', $departmentId)
            ->where('role_id', $roleId)
            ->exists();
    }


    protected function generateCombinations(array $departments, array $roles): Collection
    {
        return collect($departments)
            ->crossJoin($roles)
            ->map(fn($pair) => [
                'department_id' => $pair[0],
                'role_id' => $pair[1]
            ]);
    }

    protected function getExistingCombinations(array $departments, array $roles): Collection
    {
        return $this->model
            ->select('department_id', 'role_id')
            ->whereIn('department_id', $departments)
            ->get()
            ->map(fn($item) => ['department_id' => $item->department_id, 'role_id' => $item->role_id]);
    }

    protected function calculateDiffs(Collection $new, Collection $existing): array
    {
        $newKeyed = $new->keyBy(fn($r) => "{$r['department_id']}-{$r['role_id']}");
        $existingKeyed = $existing->keyBy(fn($r) => "{$r['department_id']}-{$r['role_id']}");

        $toInsert = $newKeyed->diffKeys($existingKeyed)->values();

        $toDelete = $existingKeyed->diffKeys($newKeyed)->keys();

        return [$toInsert, $toDelete];
    }

    protected function deleteCombinations(Collection $toDelete): void
    {
        if ($toDelete->isEmpty()) return;

        $this->model->where(function ($query) use ($toDelete) {
            $toDelete->each(function ($key) use ($query) {
                [$departmentId, $roleId] = explode('-', $key);
                $query->orWhere(function ($q) use ($departmentId, $roleId) {
                    $q->where('department_id', $departmentId)
                        ->where('role_id', $roleId);
                });
            });
        })->delete();
    }

    protected function insertCombinations(Collection $toInsert): void
    {
        if ($toInsert->isEmpty()) {
            return;
        }

        $this->model->insert($toInsert->toArray());
    }
}
