<?php

namespace Modules\RolePermission\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermission\Enums\SystemRole;
use Modules\RolePermission\Services\RoleService;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{

    public function __construct(
        protected RoleService $roleService,
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $main_roles = SystemRole::idWithLabels();
        foreach ($main_roles as $id => $role) {
            Role::query()->updateOrCreate(
                ['id' => $id],
                ['name' => $role]
            );
            $this->command->info("Role: '{$role} id: {$id}' created.");
        }
    }
}