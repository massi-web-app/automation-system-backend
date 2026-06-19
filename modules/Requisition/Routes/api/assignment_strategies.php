<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\AssignmentStrategyController;

Route::prefix('assignment-strategies')
     ->controller(AssignmentStrategyController::class)
     ->name('assignment-strategies.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('{strategy}/approvers', 'indexApprover')
               ->name('approvers')
               ->permissions(RequisitionPermissionEnum::Management);
     });
