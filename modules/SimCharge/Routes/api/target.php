<?php

use Illuminate\Support\Facades\Route;
use Modules\SimCharge\Enums\Permissions\SimChargeReqPermissionEnum;
use Modules\SimCharge\Http\Controllers\Api\V1\TargetController;

Route::controller(TargetController::class)
     ->middleware(['auth.api'])
     ->name('target_sim_charges.')
     ->prefix('target-sim-charges')
     ->group(function () {

          Route::get('/users', 'indexUser')
               ->name('users.index')
               ->permissions(SimChargeReqPermissionEnum::UserTarget);

          Route::get('/departments', 'indexDepartment')
               ->name('departments.index')
               ->permissions(SimChargeReqPermissionEnum::DepartmentTarget);
     });
