<?php


use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\V1\AuthController;


Route::controller(AuthController::class)
     ->group(function () {

          Route::post('login', 'login')->name('login')->middleware('throttle:6,1');

          Route::post('logout',  'logout')->name('logout')
               ->middleware('auth.api');
     });
