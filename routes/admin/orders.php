<?php

use App\Http\Controllers\Admin\Shop\Order\OrderCopyController;
use App\Http\Controllers\Admin\Shop\Order\OrderCreateController;
use App\Http\Controllers\Admin\Shop\Order\OrderDeleteController;
use App\Http\Controllers\Admin\Shop\Order\OrderDuplicateController;
use App\Http\Controllers\Admin\Shop\Order\OrderIndexController;
use App\Http\Controllers\Admin\Shop\Order\OrdersAdminNoteController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCurrencyController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCustomerUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDateBuildController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDeliveryUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrderSendMessageController;
use App\Http\Controllers\Admin\Shop\Order\OrderShowController;
use App\Http\Controllers\Admin\Shop\Order\OrdersMergeController;
use App\Http\Controllers\Admin\Shop\Order\OrdersSelectStatusController;
use App\Http\Controllers\Admin\Shop\Order\OrdersTreckCodeController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemAddController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemUpdateController;
use App\Http\Middleware\OrderIsNotClose;
use Illuminate\Support\Facades\Route;

Route::as('orders.')->prefix('orders')->group(function () {
    Route::get('/{status?}', OrderIndexController::class)->name('index');
    Route::get('/order/{order}', OrderShowController::class)->name('order');

    Route::prefix('ajax')->as('ajax.')->group(function () {
        Route::patch('/admin-note/{order}', OrdersAdminNoteController::class)->name('admin-note');
        Route::get('/copy-order/{order}', OrderCopyController::class)->name('copy-order');

        Route::get('/create-order/{status}', [OrderCreateController::class, 'form'])->name('create-order.form');
        Route::patch('/create-order/{status}', [OrderCreateController::class, 'create'])->name('create-order');

        Route::get('/duplicate/{order}', [OrderDuplicateController::class, 'confirm'])->name('duplicate.confirm');
        Route::patch('/duplicate/{order}', [OrderDuplicateController::class, 'create'])->name('duplicate.create');

        Route::get('/merge/{targetOrder}/source/{sourceOrder}', [OrdersMergeController::class, 'confirm'])->name('merge.confirm');
        Route::patch('/merge/{targetOrder}/source/{sourceOrder}', [OrdersMergeController::class, 'create'])->name('merge.create');

        Route::get('/remove/order/{order}', [OrderDeleteController::class, 'confirm'])->name('remove.confirm');
        Route::patch('/remove/order/{order}', [OrderDeleteController::class, 'remove'])->name('remove');

        Route::middleware(OrderIsNotClose::class)->group(function () {
            Route::patch('/date_build/{order}', OrdersDateBuildController::class)->name('date_build');

            Route::patch('/select_status/{order}', OrdersSelectStatusController::class)->name('select_status');

            Route::patch('/status-treck-code/{order}', [OrdersTreckCodeController::class, 'statusTreckCode'])->name('status-treck-code');
            Route::patch('/treck-code/{order}', [OrdersTreckCodeController::class, 'treckCode'])->name('treck-code');

            Route::patch('/currency/{order}', OrdersCurrencyController::class)->name('currency')->middleware(OrderIsNotClose::class);

            Route::get('/delivery/{delivery}/order/{order}', [OrdersDeliveryUpdateController::class, 'show'])->name('delivery-form');
            Route::patch('/delivery-update/{order}', [OrdersDeliveryUpdateController::class, 'update'])->name('delivery-update');

            Route::get('/customer-order/{order}', [OrdersCustomerUpdateController::class, 'show'])->name('customer-form');
            Route::patch('/customer-update/{order}', [OrdersCustomerUpdateController::class, 'update'])->name('customer-update');

            Route::patch('/order-item-update/{order}', OrderItemUpdateController::class)->name('order_item_update');

            Route::get('/order-item-add/{order}', [OrderItemAddController::class, 'show'])->name('order_item_add_form');
            Route::patch('/order-item-add/{order}', [OrderItemAddController::class, 'add'])->name('order_item_add');

            Route::post('/order-send-message/{order}', OrderSendMessageController::class)->name('order_send_message');
        });
    });
});
