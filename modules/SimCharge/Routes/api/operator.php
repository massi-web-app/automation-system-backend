<?php

use Illuminate\Support\Facades\Route;
use Modules\SimCharge\Http\Controllers\Api\V1\OperatorController;

Route::controller(OperatorController::class)
     ->middleware(['auth.api'])
     ->name('operators.')
     ->prefix('operators')
     ->group(function () {

          Route::get('/', 'index')->name('index');
     });
