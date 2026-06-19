<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Enums\Permissions\ProductCategoryPermissionEnum;
use Modules\Product\Enums\Permissions\ProductPermissionEnum;
use Modules\Product\Http\Controllers\ProductCategory\ProductCategoryController;

Route::middleware(['api', 'auth.api'])
    ->name('product_category.')
    ->prefix('/api/product-category')
    ->controller(ProductCategoryController::class)
    ->group(function () {

        Route::get('/{productCategory}/show-list-product-attribute',  'listProductAttributeTheProductCategory')
            ->name('list-product-attribute-the-product-category')
            ->permissions(
                ProductCategoryPermissionEnum::ViewAny,
                ProductAttrPermissionEnum::ViewAny
            );

        Route::post('/store',  'store')
            ->name('store')
            ->permissions(ProductCategoryPermissionEnum::Create);

        Route::put('/{productCategory}/update',  'update')
            ->name('update')
            ->permissions(ProductCategoryPermissionEnum::Update);

        Route::post('/{productCategory}/update-image',  'updateImage')
            ->name('update-image')
            ->permissions(ProductCategoryPermissionEnum::UploadImage);

        Route::delete('/{productCategory}/delete',  'destroy')
            ->name('destroy')
            ->permissions(ProductCategoryPermissionEnum::Create);

        Route::get('/list',  'list')
            ->name('list')
            ->permissions(
                ProductCategoryPermissionEnum::ViewAny,
                ProductPermissionEnum::Entry,
                ProductAttrPermissionEnum::ViewAny,
                ProductPermissionEnum::ViewAny
            );
    });
