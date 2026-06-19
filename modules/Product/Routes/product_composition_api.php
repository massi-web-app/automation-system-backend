<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\CompositionPermissionEnum;
use Modules\Product\Http\Controllers\ProductComposition\ProductCompositionController;

Route::controller(ProductCompositionController::class)
     ->middleware(['api', 'auth.api'])
     ->prefix("api/product-compositions")
     ->name('product_compositions.')
     ->group(function () {

          
          Route::post('assemble', 'assemble')
               ->name('assemble')
               ->permissions(CompositionPermissionEnum::Assemble);

          Route::patch('dissemble', 'dissemble')
               ->name('dissemble')
               ->permissions(CompositionPermissionEnum::Dissemble);


          Route::get('sub-product', 'subProduct')
               ->name('sub_product')
               ->permissions(CompositionPermissionEnum::ViewAny);

          Route::get('location', 'location')
               ->name('location')
               ->permissions(CompositionPermissionEnum::ViewAny);
     });
