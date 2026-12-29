<?php

use App\Http\Controllers\Admin\Shop\Product\ProductCommentsIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductCreateController;
use App\Http\Controllers\Admin\Shop\Product\ProductIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductRemoveImgGallery;
use App\Http\Controllers\Admin\Shop\Product\ProductResetCatalogController;
use App\Http\Controllers\Admin\Shop\Product\ProductSearchController;
use App\Http\Controllers\Admin\Shop\Product\ProductShowController;
use App\Http\Controllers\Admin\Shop\Product\ProductSimilarController;
use App\Http\Controllers\Admin\Shop\Product\ProductToggleStatusController;
use App\Http\Controllers\Admin\Shop\Product\ProductUpdateController;
use Illuminate\Support\Facades\Route;

Route::as('product.')->prefix('product')->group(function () {
    Route::get('/index/{status?}', ProductIndexController::class)->name('index');

    Route::get('/search', [ProductSearchController::class, 'search'])->name('search');
    Route::get('/row/{product}', [ProductSearchController::class, 'row'])->name('row');

    Route::get('/show/{product}', ProductShowController::class)->name('show');

    Route::get('/create', [ProductCreateController::class, 'show'])->name('create.show');
    Route::patch('/create', [ProductCreateController::class, 'create'])->name('create');

    Route::get('/update/{product}', [ProductUpdateController::class, 'show'])->name('update.show');
    Route::patch('/update/{product}', [ProductUpdateController::class, 'update'])->name('update');

    Route::get('/toggle-status/{product_id}', ProductToggleStatusController::class)->name('toggle.status');

    Route::post('/remove-img-gallery', ProductRemoveImgGallery::class)->name('remove.img.gallery');

    Route::get('/reset-catalog', ProductResetCatalogController::class)->name('reset.catalog');

    Route::patch('/similar-add', [ProductSimilarController::class, 'add'])->name('similar_add');
    Route::patch('/similar-remove', [ProductSimilarController::class, 'remove'])->name('similar_remove');

    Route::as('comment.')->prefix('comment')->group(function () {
        Route::get('/', ProductCommentsIndexController::class)->name('index');
    });
});
