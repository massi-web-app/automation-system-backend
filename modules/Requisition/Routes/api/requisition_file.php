<?php

use Illuminate\Support\Facades\Route;
use Modules\Requisition\Http\Controllers\RequisitionFileController;

Route::prefix('requisition-files')
    ->controller(RequisitionFileController::class)
    ->name('requisition-files.')
    ->middleware(
        [
            'auth.api'
        ]
    )
    ->group(function () {

        Route::post('', 'store')->name('store');
        Route::get('{file}/download', 'download')->name('download');
    });
