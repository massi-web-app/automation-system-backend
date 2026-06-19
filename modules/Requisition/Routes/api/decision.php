<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Http\Controllers\DecisionController;

Route::controller(DecisionController::class)
     ->prefix('decisions')
     ->name('decisions.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::post('flows/{openFlow}', 'applyAction')->name('apply-action');
     });
