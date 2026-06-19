<?php

use Illuminate\Support\Facades\Route;
use Modules\SimCharge\Enums\Permissions\SimChargeReqPermissionEnum;
use Modules\SimCharge\Http\Controllers\Api\V1\SimChargeReqController;

Route::controller(SimChargeReqController::class)
     ->middleware(['auth.api'])
     ->name('sim_charge_requisitions.')
     ->prefix("sim-charge-requisitions")
     ->group(function () {

          Route::get('/', 'index')
               ->name('index')
               ->permissions(SimChargeReqPermissionEnum::ViewAny);

          Route::get('{chargeReg}', 'show')
               ->name('show')
               ->permissions(SimChargeReqPermissionEnum::ViewAny);
     });
