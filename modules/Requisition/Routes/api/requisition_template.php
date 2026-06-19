<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Http\Controllers\RequisitionTemplateController;

Route::prefix('requisition-template')
     ->controller(RequisitionTemplateController::class)
     ->name('requisition-template.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')
               ->name('index')
               ->permissions(RequisitionPermissionEnum::Management);


          Route::get('{template}', 'show')
               ->name('show')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::post('', 'store')
               ->name('store')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('types/{requisitionType}', 'indexByType')
               ->name('index_by_type')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::put('{template}', 'update')
               ->name('update')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::delete('{template}', 'destroy')
               ->name('destroy')
               ->permissions(RequisitionPermissionEnum::Management);

          Route::get('{template}/steps', 'indexSteps')
               ->name('index-steps')
               ->permissions(RequisitionPermissionEnum::Management);
     });
