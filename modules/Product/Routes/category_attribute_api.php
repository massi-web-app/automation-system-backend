<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\ProductAttribute\CategoryAttributeController;

Route::middleware(['api', 'auth.api'])
    ->name('product_categories.attributes.')
    ->prefix('/api')
    ->controller(CategoryAttributeController::class)
    ->group(function () {


        Route::get('product-categories/{category}/attributes/{attribute}/detach-info', 'detachInfo')
            ->name('detach_info')
            ->scopeBindings()
            ->permissions(ProductAttrPermissionEnum::Delete);

        Route::delete('product-categories/{category}/attributes/{attribute}', 'detach')
            ->name('detach')
            ->scopeBindings()
            ->permissions(ProductAttrPermissionEnum::Delete);
    });
