<?php

use Illuminate\Support\Facades\Route;
use Modules\Department\Enums\DepartmentPermission;
use Modules\RolePermission\Enums\UserDepartmentPermissionEnum;
use Modules\Department\Http\Controllers\Api\V1\DepartmentController;

Route::controller(DepartmentController::class)
     ->middleware(['api', 'auth.api'])
     ->name('departments.')
     ->prefix("api/departments")
     ->group(function () {

          Route::get('/', 'index')
               ->name('index')
               ->permissions(
                    DepartmentPermission::ViewAny,
                    UserDepartmentPermissionEnum::Attach
               );

          Route::post('/', 'store')
               ->name('store')
               ->permissions(DepartmentPermission::Create);

          Route::get('{department}', 'show')
               ->name('show')
               ->permissions(DepartmentPermission::View);

          Route::put('{department}', 'update')
               ->name('update')
               ->permissions(DepartmentPermission::Update);

          Route::delete('{department}', 'destroy')
               ->name('delete')
               ->permissions(DepartmentPermission::Delete);
     });
