<?php

use Illuminate\Support\Facades\Route;
use Modules\RolePermission\Enums\UserDepartmentPermissionEnum;
use Modules\RolePermission\Http\Controllers\Api\V1\DepartmentAllowedRoleController;
use Modules\User\Enums\UserPermissionEnum;

Route::prefix('department-allowed-role')
    ->controller(DepartmentAllowedRoleController::class)
    ->name('department-allowed-roles.')
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {


        Route::post('sync', 'sync')
            ->name('sync')
            ->permissions(UserDepartmentPermissionEnum::AllowedSync);

        Route::get('{departmentId}', 'getRoles')
            ->name('get_roles')
            ->permissions(
                UserDepartmentPermissionEnum::AllowedSync,
                UserPermissionEnum::Create,
                UserDepartmentPermissionEnum::Attach
            );
    });
