<?php

use Illuminate\Support\Facades\Route;
use Modules\RolePermission\Enums\UserDepartmentPermissionEnum;
use Modules\RolePermission\Http\Controllers\Api\V1\UserDepartmentController;

Route::prefix('/user-department')
    ->controller(UserDepartmentController::class)
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {

        Route::post('/attach', 'attach')
            ->permissions(UserDepartmentPermissionEnum::Attach);

        Route::get('/users', 'indexUser')
            ->permissions(UserDepartmentPermissionEnum::Attach);

        Route::post('change-department', 'changeDepartment')
            ->permissions(UserDepartmentPermissionEnum::Attach);

        Route::delete('{userDepartmentRole}', 'destroy')
            ->permissions(UserDepartmentPermissionEnum::Attach);
    });
