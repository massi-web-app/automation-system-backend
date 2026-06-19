<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Http\Controllers\RequisitionController;

Route::prefix('requisitions')
     ->controller(RequisitionController::class)
     ->name('requisitions.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')->name('index');
          Route::get('involve', 'involve')->name('involve');
          Route::get('{requisition}', 'show')->name('show');
          Route::get('{requisition}/workflow', 'workflow')->name('workflow');
          Route::get('{requisition}/flow-back', 'flowBack')->name('flow_back');
          Route::patch('{openRequisition}/terminate', 'terminate')->name('terminate');
     });
