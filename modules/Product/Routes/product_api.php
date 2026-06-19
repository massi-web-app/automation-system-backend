<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductPermissionEnum;
use Modules\Product\Http\Controllers\Product\ProductController;

Route::middleware(['api', 'auth.api'])
    ->name('products.')
    ->prefix('/api/products')
    ->controller(ProductController::class)
    ->group(function () {


        Route::get('/list', 'list')
            ->name('list')
            ->permissions(ProductPermissionEnum::ViewAny);

        Route::get('/search',  'search')
            ->name('search')
            ->permissions(ProductPermissionEnum::ViewAny);

        Route::get('units', 'units')
            ->name('units')
            ->permissions(ProductPermissionEnum::Entry);

        Route::put('{product}', 'update')
            ->name('update')
            ->permissions(ProductPermissionEnum::ViewAny);
    });
