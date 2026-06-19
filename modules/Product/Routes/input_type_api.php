<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Http\Controllers\InputType\InputTypeController;

Route::middleware(['api', 'auth.api'])
    ->name('input-types.')
    ->prefix('/api/input-types')
    ->controller(InputTypeController::class)
    ->group(function () {

        Route::get('/list',  'list')
            ->name('list')
            ->permissions(
                ProductAttrPermissionEnum::Create,
                ProductAttrPermissionEnum::Attach,
                ProductAttrPermissionEnum::Update
            );
    });
