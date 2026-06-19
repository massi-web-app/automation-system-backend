<?php

namespace Modules\RolePermission\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Modules\RolePermission\Repositories\PermissionRepository;


class PermissionService
{

    public function __construct(
        private PermissionRepository $repository,
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->get();
    }

    public function getWithGroupBy()
    {
        $permissions = $this->getAll();

        $groupPermissions = $this->groupBy($permissions);

        return $this->sortGroup($groupPermissions)->values();
    }

    private function sortGroup($permissions): Collection
    {
        $order = $this->getSortGroup();
        return $permissions->sortBy(fn($item) => $order->search($item['group']));
    }

    private function getSortGroup(): Collection
    {
        return collect([
            'user',
            'colleague',
            'role',
            'department',
            'requisition',
            'unit',
            'product',
            'product_category',
            'product_attribute',
            'product_composition',
            'receipt',
            'sim_charge',
            'sim_charge_req'
        ]);
    }

    private function groupBy(Collection $permissions): Collection
    {
        return $permissions
            ->groupBy(
                fn($permission): string => Str::before($permission->name_code, '.')
            )
            ->map(
                fn($items, $groupName) => [
                    'group' => $groupName,
                    'permissions' => $items
                ]
            );
    }
}
