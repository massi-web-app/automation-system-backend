<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductPermissionEnum;
use Modules\Product\Http\Controllers\ProductInventory\ProductInventoryController;

Route::middleware(['api', 'auth.api'])
    ->name('product-inventory.')
    ->prefix('/api/product-inventory')
    ->group(function () {

        Route::get('/products', [
            ProductInventoryController::class,
            'list'
        ])->permissions(ProductPermissionEnum::ViewAny);


        Route::get('/products/placementOfGoods', [
            ProductInventoryController::class,
            'placementOfGoods'
        ]);


        Route::get('/products/{product}', [
            \Modules\Product\Http\Controllers\ProductInventory\ProductMovementController::class,
            'history'
        ]);


    });
