<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionStepController;

Route::controller(RequisitionStepController::class)
     ->name('requisition-steps.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('requisition-steps/', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('requisition-steps/{step}/actions', 'indexAction')
               ->name('index-action')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::patch('requisition-steps/{step}', 'update')
               ->name('update')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('requisition-steps/{step}/delete-info', 'destroyInfo')
               ->name('destroy-info')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::delete('requisition-steps/{step}', 'destroy')
               ->name('destroy')
               ->permissions(RequisitionPermissionEnum::Management);
     });
