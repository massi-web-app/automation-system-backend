<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Enums\ColleaguePermissionEnum;
use Modules\User\Http\Controllers\V1\ColleagueController;

Route::prefix('colleague')
    ->name('colleague.')
    ->controller(ColleagueController::class)
    ->middleware('auth.api')
    ->group(function () {

        Route::get('/list',  'list')
            ->name('list')
            ->permissions(ColleaguePermissionEnum::ViewAny);

        Route::post('/create',  'create')
            ->name('create')
            ->permissions(ColleaguePermissionEnum::Create);

        Route::put('/{colleague}',  'update')
            ->name('update')
            ->permissions(ColleaguePermissionEnum::Update);

        Route::delete('/{colleague}',  'delete')
            ->name('delete')
            ->permissions(ColleaguePermissionEnum::Delete);

        Route::match(['put', 'patch'], '/{colleague}/restore',  'restore')
            ->name('restore')
            ->permissions(ColleaguePermissionEnum::Restore);

        Route::get('{colleague}/signature',  'getSignature')
            ->name('get_signature')
            ->permissions(ColleaguePermissionEnum::SignatureView);

        Route::get('signature',  'loginUserSignature')->name('login_signature');

        Route::post('my-signature',  'uploadMySignature')
            ->name('uploadMySignature')
            ->permissions(ColleaguePermissionEnum::MySignatureCreate);

        Route::post('/signature/select-user',  'uploadSignatureUser')
            ->name('uploadSignatureUser')
            ->permissions(ColleaguePermissionEnum::SignatureCreate);
    });
