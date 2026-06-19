<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\ActionTypeController;

Route::controller(ActionTypeController::class)
     ->prefix('action-types')
     ->name('action-types.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);
     });
