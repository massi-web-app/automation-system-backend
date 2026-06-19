<?php

declare(strict_types=1);


use Illuminate\Support\Facades\Route;
use Modules\Department\Enums\DepartmentPermission;
use Modules\User\Enums\ColleaguePermissionEnum;
use Modules\User\Enums\UserPermissionEnum;
use Modules\User\Http\Controllers\V1\UserController;

Route::prefix('users')
    ->name('users.')
    ->controller(UserController::class)
    ->middleware('auth.api')
    ->group(function () {

        Route::post('create', 'create')
            ->name('create')
            ->permissions(UserPermissionEnum::Create);

        Route::get('list-only-system', 'listOnlySystem')
            ->name('listOnlySystem')
            ->permissions(
                UserPermissionEnum::ViewOnlySystem,
                ColleaguePermissionEnum::SignatureView
            );

        Route::get('trashed', 'trashed')
            ->name('trashed')
            ->permissions(
                UserPermissionEnum::ViewOnlySystem,
            );

        Route::post('{userTrashed}/restore', 'restore')
            ->name('restore')
            ->permissions(
                UserPermissionEnum::ViewOnlySystem,
            );

        Route::get('list-all-users-departments/{departmentId}', 'listAllUsersTheDepartment')
            ->name('listAllUsersTheDepartment')
            ->whereNumber('departmentId')
            ->permissions(DepartmentPermission::View);

        Route::match(['put', 'patch'], '/{user}/update', 'updateUser')
            ->name('update')
            ->permissions(UserPermissionEnum::Update);

        Route::match(['put', 'patch'], '/change-status/{user}', 'changeStatus')
            ->name('change.status')
            ->permissions(UserPermissionEnum::StatusUpdate);

        Route::get('get-current-user', 'getCurrentUser')
            ->name('current');

        Route::get('info', 'getUserInfo')
            ->name('info');

        Route::get('list-users-only-general-system', 'listOnlyGeneralSystem');

        Route::delete('{user}', 'destroy')
            ->name('destroy')
            ->permissions(UserPermissionEnum::Delete);

        Route::delete('{user}/departments/{department}', 'detachFromDepartment')
            ->name('detachFromDepartment')
            ->scopeBindings()
            ->permissions(UserPermissionEnum::Delete);

        Route::get('my-analytics', 'myAnalytics');

        Route::post('change-password', 'changePassword');
    });
