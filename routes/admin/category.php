<?php

use App\Http\Controllers\Admin\Shop\Category\CategoryCreateController;
use App\Http\Controllers\Admin\Shop\Category\CategoryDeleteController;
use App\Http\Controllers\Admin\Shop\Category\CategoryIndexController;
use App\Http\Controllers\Admin\Shop\Category\CategoryProductsController;
use App\Http\Controllers\Admin\Shop\Category\CategoryShowController;
use App\Http\Controllers\Admin\Shop\Category\CategoryStatusController;
use App\Http\Controllers\Admin\Shop\Category\CategoryUpdateController;
use Illuminate\Support\Facades\Route;

foreach (['category', 'selection', 'country'] as $type) {
    Route::as($type . '.')->prefix($type)->group(function () use ($type) {
        Route::get('/', CategoryIndexController::class)
            ->name('index')
            ->defaults('type', $type);

        // Просмотр категории
        Route::get('/show/{id}', CategoryShowController::class)
            ->name('show')
            ->whereNumber('id')
            ->defaults('type', $type);

        // Товары категории в модальном окне
        Route::get('/products/{id}', CategoryProductsController::class)
            ->name('products')
            ->whereNumber('id')
            ->defaults('type', $type);

        // Создание категории
        Route::get('/create', [CategoryCreateController::class, 'form'])
            ->name('create.form')
            ->defaults('type', $type);
        Route::post('/create', [CategoryCreateController::class, 'create'])
            ->name('create')
            ->defaults('type', $type);

        // Редактирование категории
        Route::get('/edit/{id}', [CategoryUpdateController::class, 'form'])
            ->name('edit.form')
            ->whereNumber('id')
            ->defaults('type', $type);
        Route::patch('/edit/{id}', [CategoryUpdateController::class, 'edit'])
            ->name('edit')
            ->whereNumber('id')
            ->defaults('type', $type);

        // Удаление категории
        Route::get('/delete/{id}', [CategoryDeleteController::class, 'confirm'])
            ->name('delete.confirm')
            ->whereNumber('id')
            ->defaults('type', $type);
        Route::patch('/delete/{id}', [CategoryDeleteController::class, 'remove'])
            ->name('delete')
            ->whereNumber('id')
            ->defaults('type', $type);

        // AJAX-переключатель статуса
        Route::get('/ajax/status/{id}', CategoryStatusController::class)
            ->name('ajax.status')
            ->whereNumber('id')
            ->defaults('type', $type);
    });
}
