<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Enums\Permissions\ReceiptPermissionEnum;
use Modules\Product\Http\Controllers\Receipt\ReceiptController;
use Modules\Product\Http\Controllers\Receipt\InboxReceiptController;

Route::middleware(['api', 'auth.api'])
    ->name('receipts.')
    ->prefix('/api/receipts')
    ->group(function () {

        Route::controller(ReceiptController::class)
            ->group(function () {

                Route::get('/list', 'list')
                    ->name('list')
                    ->permissions(ReceiptPermissionEnum::ViewAny);


                Route::get('/list/show-all-users', 'showAllUsersForManageRecipient')
                    ->name('showAllUsersForManageRecipient')
                    ->permissions(ReceiptPermissionEnum::ViewAny);


                Route::get('/list/show-items', 'showItems')
                    ->name('showItems')
                    ->permissions(ReceiptPermissionEnum::ViewAny);

                Route::get('/delivered-products', 'deliveredProducts')
                    ->name('delivered_products')
                    ->permissions(ReceiptPermissionEnum::ViewAny);


                Route::post('/exit', 'exitReceipt')
                    ->name('exitReceipt')
                    ->permissions(ReceiptPermissionEnum::Create);


                Route::get('/{receipt}/show-details', 'showDetails')
                    ->name('details');


                Route::post('/', 'store')
                    ->name('store')
                    ->permissions(ReceiptPermissionEnum::Create);


                Route::post('/{receipt}/add-items', 'addItems')
                    ->name('receipt.add-items')
                    ->permissions(ReceiptPermissionEnum::Update);


                Route::post('/{receipt}/change-status', 'changeStatus')
                    ->name('receipt.change-status')
                    ->permissions(ReceiptPermissionEnum::Update);


                Route::put('/receipt-items/{receiptItem}/update-item', 'updateItems')
                    ->name('receipt.update-items')
                    ->permissions(ReceiptPermissionEnum::Update);


                Route::delete('/receipt-items/{receipt}/remove-item', 'removeItems')
                    ->name('receipt.remove-items')
                    ->permissions(ReceiptPermissionEnum::Delete);

                Route::get('/allow-departments', 'allowDepartments')
                    ->name('department')
                    ->permissions(ReceiptPermissionEnum::Create);

                Route::get('/allow-colleagues', 'allowColleague')
                    ->name('colleague')
                    ->permissions(ReceiptPermissionEnum::Create);


                Route::get('/colleagues/{colleague}/signature', 'getSignature')
                    ->name('get_signature');
            });


        /**
         * Routes for Inbox Receipt
         */
        Route::get('/show-receipt-user/inbox', [
            InboxReceiptController::class,
            'showReceiptUserInbox'
        ])->name('show-receipt-user.inbox');


        //sign the receipt

        Route::post('/{receipt}/signature', [
            \Modules\Product\Http\Controllers\Receipt\SignRecipientController::class,
            'sign'
        ])->name('receipt.signature');
    });
