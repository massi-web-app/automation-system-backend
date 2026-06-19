<?php

use Illuminate\Support\Facades\Route;
use Modules\SimCharge\Http\Controllers\Api\V1\MySimChargeController;


Route::controller(MySimChargeController::class)
     ->middleware(['auth.api'])
     ->name('my_sim_charges.')
     ->prefix("my-sim-charges")
     ->group(function () {

          Route::get('/', 'index')->name('index');
          Route::post('/', 'store')->name('store');
          Route::put('report', 'report')->name('report');
          Route::get('{chargeReg}', 'show')->name('show');
     });
