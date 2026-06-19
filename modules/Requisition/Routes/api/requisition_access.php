<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionAccessController;

Route::prefix('requisition-accesses')
    ->controller(RequisitionAccessController::class)
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {

        Route::get('', 'index')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::post('', 'store')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::put('{access}', 'update')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::delete('{access}', 'destroy')
            ->permissions(RequisitionPermissionEnum::Management);
    });
