<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionActionController;

Route::controller(RequisitionActionController::class)
     ->prefix('requisition-actions')
     ->name('requisition-actions.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::put("{action}", 'update')
               ->name('update')
               ->permissions(RequisitionPermissionEnum::Management);
     });
