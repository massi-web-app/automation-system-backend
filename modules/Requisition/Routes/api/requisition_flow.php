<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionFlowController;

Route::prefix('requisition-flows')
     ->controller(RequisitionFlowController::class)
     ->name('requisition-flows.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('requisition/{requisition}', 'steps')
               ->name('steps')
               ->permissions(RequisitionPermissionEnum::Management);
     });
