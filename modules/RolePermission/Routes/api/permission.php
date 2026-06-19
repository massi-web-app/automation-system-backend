<?php

use Illuminate\Support\Facades\Route;
use Modules\RolePermission\Enums\RolePermissionEnum;
use Modules\RolePermission\Http\Controllers\Api\V1\PermissionController;

Route::prefix('permissions')
    ->controller(PermissionController::class)
    ->name('permissions.')
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {

        Route::get('', 'index')
            ->name('index')
            ->permissions(RolePermissionEnum::PermissionSync);
    });
