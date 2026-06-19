<?php

use Illuminate\Support\Facades\Route;
use Modules\RolePermission\Enums\RolePermissionEnum;
use Modules\RolePermission\Http\Controllers\Api\V1\RoleController;

Route::prefix('roles')
    ->controller(RoleController::class)
    ->name('roles.')
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {

        Route::get('', 'index')
            ->name('index')
            ->permissions(RolePermissionEnum::ViewAny);

        Route::post('', 'store')
            ->name('store')
            ->permissions(RolePermissionEnum::Create);

        Route::put('{role}', 'update')
            ->name('update')
            ->permissions(RolePermissionEnum::Update);

        Route::delete('{role}', 'destroy')
            ->name('delete')
            ->permissions(RolePermissionEnum::Delete);
            

        Route::get('grantable', 'grantable')
            ->name('grantable')
            ->permissions(RolePermissionEnum::PermissionSync);

        Route::get('{role}', 'show')
            ->name('show')
            ->permissions(RolePermissionEnum::PermissionSync);

        Route::post('{role}/sync-permission', 'syncPermission')
            ->name('sync_permission')
            ->permissions(RolePermissionEnum::PermissionSync);
    });
