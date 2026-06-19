<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Receipt\MyReceiptController;

Route::middleware(['api', 'auth.api'])
    ->prefix('/api/my-receipts')
    ->group(function () {

        Route::controller(MyReceiptController::class)
            ->group(function () {

                Route::get('/delivered-products', 'deliveredProducts');
            });
    });
