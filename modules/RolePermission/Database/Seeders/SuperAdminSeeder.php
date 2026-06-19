<?php

namespace Modules\RolePermission\Database\Seeders;

use Modules\User\Models\User;
use Illuminate\Database\Seeder;
use Modules\RolePermission\Services\RoleService;
use Modules\RolePermission\Models\UserDepartmentRole;

class SuperAdminSeeder extends Seeder
{

    public function __construct(
        protected RoleService $roleService,
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managerSystemRole = $this->roleService->getManagerSystem();

        $user = User::where('personal_code', 1111)->first();

        UserDepartmentRole::firstOrCreate(
            ['user_id' => $user->id, 'role_id' => $managerSystemRole->id]
        );
    }
}
