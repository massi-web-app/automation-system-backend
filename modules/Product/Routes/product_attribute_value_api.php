<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\ProductAttribute\ProductAttributeValueController;

Route::middleware(['api', 'auth.api'])
    ->prefix('/api/product-attribute-value')
    ->controller(ProductAttributeValueController::class)
    ->group(function () {

        Route::get('/{imageAttributeValue}/image',  'image')
            ->permissions(ProductAttrPermissionEnum::ViewAny);

        Route::get('/{attributeValue}/logs',  'logs')
            ->permissions(ProductAttrPermissionEnum::ViewAny);
    });
