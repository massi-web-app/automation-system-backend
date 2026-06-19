<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\ProductAttributeOption\ProductAttributeOptionController;

Route::middleware(['api', 'auth.api'])
    ->name('product_attribute_option.')
    ->prefix('/api/product-attribute-option')
    ->controller(ProductAttributeOptionController::class)
    ->group(function () {

        Route::post('/store', 'store')
            ->name('store')
            ->permissions(
                ProductAttrPermissionEnum::Create,
                ProductAttrPermissionEnum::Attach,
                ProductAttrPermissionEnum::Update
            );

        Route::get('/list', 'list')
            ->name('list')
            ->permissions(
                ProductAttrPermissionEnum::Create,
                ProductAttrPermissionEnum::Attach,
                ProductAttrPermissionEnum::Update
            );
    });
