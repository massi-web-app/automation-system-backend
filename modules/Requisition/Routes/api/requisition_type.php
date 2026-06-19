<?php


use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionTypeController;


Route::prefix('/requisition/requisition-types')
    ->middleware('auth.api')
    ->name('requisition.')
    ->controller(RequisitionTypeController::class)
    ->group(function () {

        Route::post('store', 'store')
            ->name('store')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::get('list', 'list')
            ->name('list');

        Route::match(['put', 'patch'], '{requisitionType}/update', 'update')
            ->name('update')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::delete('{requisitionType}/delete', 'destroy')
            ->name('destroy')
            ->permissions(RequisitionPermissionEnum::Management);

        Route::get('templates', 'indexWithTemplate')
            ->name('index_with_template')
            ->permissions(RequisitionPermissionEnum::Management);
    });
