<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionSettingController;

Route::prefix('requisition-settings')
    ->controller(RequisitionSettingController::class)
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

        Route::delete('{setting}', 'destroy')
            ->permissions(RequisitionPermissionEnum::Management);
    });
