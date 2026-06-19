<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\ProductBatch\ProductBatchController;

Route::middleware(['api', 'auth.api'])
    ->name('product_batches.')
    ->prefix('/api/product-batches')
    ->controller(ProductBatchController::class)
    ->group(function () {

        Route::post('{batch}/add-item',  'addItem')
            ->name('add_item')
            ->permissions(ProductAttrPermissionEnum::Create);

        Route::put('{batch}/update-damaged-quantity', 'updateDamagedQuantity')
            ->name('add_damaged_quantity')
            ->permissions(ProductAttrPermissionEnum::Update);

        Route::post('delete-item', 'deleteItem')
            ->name('delete_item')
            ->permissions(ProductAttrPermissionEnum::Delete);

        Route::post('update-item', 'updateItem')
            ->name('update_item')
            ->permissions(ProductAttrPermissionEnum::Update);

        Route::post('update-general', 'updateGeneralAttribute')
            ->name('update_general')
            ->permissions(ProductAttrPermissionEnum::Update);

        Route::delete('{batch}', 'destroy')
            ->name('destroy')
            ->permissions(ProductAttrPermissionEnum::Delete);
    });
