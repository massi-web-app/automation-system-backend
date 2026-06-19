<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\UnitPermissionEnum;
use Modules\Product\Http\Controllers\Unit\UnitController;

Route::middleware(['api', 'auth.api'])
    ->name('product-units.')
    ->prefix('/api/units')
    ->controller(UnitController::class)
    ->group(function () {

        Route::get('/list',  'list')
            ->name('list')
            ->permissions(UnitPermissionEnum::ViewAny);
        

        Route::post('/store',  'store')
            ->name('store')
            ->permissions(UnitPermissionEnum::Create);

        Route::put('/{unit}/update',  'update')
            ->name('update')
            ->permissions(UnitPermissionEnum::Update);
    });
