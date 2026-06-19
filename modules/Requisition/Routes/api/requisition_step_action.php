<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionStepActionController;

Route::controller(RequisitionStepActionController::class)
     ->prefix('requisition-step-actions')
     ->name('requisition-step-actions.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::post('', 'store')
               ->name('store')
               ->permissions(RequisitionPermissionEnum::Management);


          Route::post('attach',  'attach')
               ->name('attach')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::put("/sync",  'sync')
               ->name('sync')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::delete('{stepAction}/detach',  'detach')
               ->name('detach')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::put('/{stepAction}',  'update')
               ->name('update')
               ->permissions(RequisitionPermissionEnum::Management);
     });
