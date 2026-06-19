<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionTemplateStepController;

Route::prefix('requisition-template-steps')
     ->controller(RequisitionTemplateStepController::class)
     ->name('requisition-template-steps.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::post('', 'store')
               ->name('store')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('{templateStep}', 'show')
               ->name('show')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('{templateStep}/actions', 'actions')
               ->name('actions')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::post('{template}/attach', 'attach')
               ->name('attach')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::put("{templateStep}", 'update')
               ->name('update')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::delete('{templateStep}/detach', 'detach')
               ->name('detach')
               ->permissions(RequisitionPermissionEnum::Management);
     });
