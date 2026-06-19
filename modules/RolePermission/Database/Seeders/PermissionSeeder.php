<?php

namespace Modules\RolePermission\Database\Seeders;

use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use Modules\Core\Services\PermissionRegistry;
use Modules\RolePermission\Repositories\PermissionRepository;

class PermissionSeeder extends Seeder
{

    public function __construct(
        protected PermissionRepository $repository,
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionEnums = PermissionRegistry::allPermission();

        $permissions = Arr::map($permissionEnums, function ($permissionEnum) {
            return [
                'name' => $permissionEnum->value(),
                'guard_name' => 'api',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        });

        $this->repository->upsert(
            $permissions,
            ['name'],
            ['updated_at']
        );
    }
}
