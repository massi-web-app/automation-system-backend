<?php

use Illuminate\Support\Facades\Route;
use Modules\SimCharge\Http\Controllers\Api\V1\SimChargeController;


Route::controller(SimChargeController::class)
     ->middleware(['auth.api'])
     ->name('sim-charges.')
     ->prefix("sim-charges")
     ->group(function () {

          Route::get('/', 'index')->name('index');
          Route::post('/', 'store')->name('store');
          Route::get('analytics', 'analytics')->name('analytics');
          Route::get('{simCharge}', 'show')->name('show');
          Route::put('{simCharge}', 'update')->name('update');
          Route::get('{simCharge}/reports', 'reports')->name('reports');
          Route::delete('{simCharge}', 'destroy')->name('destroy');
     });
