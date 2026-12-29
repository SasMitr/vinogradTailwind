<?php

use App\Http\Controllers\Admin\Shop\Delivery\CreateDeliveryController;
use App\Http\Controllers\Admin\Shop\Delivery\IndexDeliveryController;
use App\Http\Controllers\Admin\Shop\Delivery\RemoveDeliveryController;
use App\Http\Controllers\Admin\Shop\Delivery\ToggleStatusDeliveryController;
use App\Http\Controllers\Admin\Shop\Delivery\UpdateDeliveryController;
use Illuminate\Support\Facades\Route;

Route::as('delivery.')->prefix('delivery')->group(function () {
    Route::get('/', IndexDeliveryController::class)->name('index');
    Route::get('/toggle-status/{delivery}', ToggleStatusDeliveryController::class)->name('toggle.status');

    Route::get('/create', [CreateDeliveryController::class, 'form'])->name('create.form');
    Route::patch('/create', [CreateDeliveryController::class, 'create'])->name('create');

    Route::get('/update/{delivery}', [UpdateDeliveryController::class, 'form'])->name('update.form');
    Route::patch('/update/{delivery}', [UpdateDeliveryController::class, 'update'])->name('update');

    Route::get('/remove/{delivery}', [RemoveDeliveryController::class, 'confirm'])->name('confirm');
    Route::patch('/remove/{delivery}', [RemoveDeliveryController::class, 'remove'])->name('remove');
});
