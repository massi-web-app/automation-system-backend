<?php


use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ProductPermissionEnum;
use Modules\Product\Http\Controllers\ProductRegistration\ProductRegistrationController;

Route::middleware(['api', 'auth.api'])
    ->name('product-entry.')
    ->prefix('/api/product-entry')
    ->controller(ProductRegistrationController::class)
    ->group(function () {

        Route::get('/form', 'showForm')
            ->name('show.form')
            ->permissions(ProductPermissionEnum::Entry);

        Route::post('/process', 'processStep')
            ->name('process.step')
            ->permissions(ProductPermissionEnum::Entry);

        Route::post('/go-to/{step}', 'goToStep')
            ->where('step', '[a-zA-Z_]+')
            ->name('go.to.step')
            ->permissions(ProductPermissionEnum::Entry);

        Route::post('/reset-form', 'resetForm')
            ->name('reset.form')
            ->permissions(ProductPermissionEnum::Entry);
    });
