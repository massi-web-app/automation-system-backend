<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Http\Controllers\MyInboxController;

Route::prefix('my-inbox')
     ->controller(MyInboxController::class)
     ->name('my-inbox.')
     ->middleware(
          [
               'auth.api'
          ]
     )
     ->group(function () {

          Route::get('', 'index')->name('index');
          Route::get('history', 'history')->name('history');
          Route::get('analytics', 'analytics');
          Route::get('departments', 'indexDepartment');
          Route::get('templates', 'indexTemplate');
          Route::get('requesters', 'indexRequester');
          Route::get('actions', 'indexActions');
          Route::get('{requisition}', 'show')->name('show');
          Route::patch('flows/{flow}/review-state', 'updateReviewState');
     });
