<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\ProductAttribute\ProductAttributeController;

Route::middleware(['api', 'auth.api'])
    ->name('product_attribute.')
    ->prefix('/api/product-attribute')
    ->controller(ProductAttributeController::class)
    ->group(function () {

        Route::get('/list',  'list')
            ->name('list')
            ->permissions(ProductAttrPermissionEnum::ViewAny);

        Route::post('/store',  'store')
            ->name('store')
            ->permissions(ProductAttrPermissionEnum::Create);

        Route::post('/attach-attribute',  'attachAttribute')
            ->name('attach')
            ->permissions(ProductAttrPermissionEnum::Attach);

        Route::put('/{productAttribute}/update',  'update')
            ->name('update')
            ->permissions(ProductAttrPermissionEnum::Update);

        Route::delete('/{productAttribute}/delete',  'delete')
            ->name('delete')
            ->permissions(ProductAttrPermissionEnum::Delete);

        Route::post('/change-position',  'changePositionProductCategoryAttribute')
            ->name('change_position')
            ->permissions(ProductAttrPermissionEnum::ChangePosition);


        Route::get('{productAttribute}/options',  'options')
            ->name('options')
            ->permissions(
                ProductAttrPermissionEnum::Create,
                ProductAttrPermissionEnum::Attach,
                ProductAttrPermissionEnum::Update
            );

    });
