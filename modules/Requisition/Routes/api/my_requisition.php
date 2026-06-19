<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Http\Controllers\MyRequisitionController;

Route::prefix('my-requisitions')
     ->controller(MyRequisitionController::class)
     ->name('my-requisitions.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')->name('index');
          Route::post('', 'store')->name('store');
          Route::post('{requisition}', 'update')->name('update');
          Route::delete('{requisition}', 'destroy')->name('destroy');
          Route::get('templates', 'templates')->name('templates');
     });
