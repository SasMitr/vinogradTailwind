<?php

use App\Http\Controllers\Admin\Blog\Category\BlogCategoryCreateController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryDeleteController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryIndexController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryShowController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryStatusController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryUpdateController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostCreateController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostDeleteController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostIndexController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostShowController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostStatusController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostUpdateController;
use Illuminate\Support\Facades\Route;

Route::as('blog.')->prefix('blog')->group(function () {

    // Статьи: admin.blog.posts.*
    Route::as('posts.')->prefix('posts')->group(function () {
        Route::get('/', BlogPostIndexController::class)->name('index');

        // Просмотр статьи
        Route::get('/show/{post}', BlogPostShowController::class)->name('show');

        // Создание статьи
        Route::get('/create', [BlogPostCreateController::class, 'form'])->name('create.form');
        Route::post('/create', [BlogPostCreateController::class, 'create'])->name('create');

        // Редактирование статьи
        Route::get('/edit/{post}', [BlogPostUpdateController::class, 'form'])->name('edit.form');
        Route::patch('/edit/{post}', [BlogPostUpdateController::class, 'edit'])->name('edit');

        // Удаление статьи
        Route::delete('/delete/{post}', BlogPostDeleteController::class)->name('delete');

        // AJAX-переключатели
        Route::get('/ajax/status/{post}', BlogPostStatusController::class)->name('ajax.status');
    });

    // Категории: admin.blog.categories.*
    Route::as('categories.')->prefix('categories')->group(function () {
        Route::get('/', BlogCategoryIndexController::class)->name('index');

        // Просмотр категории
        Route::get('/show/{category}', BlogCategoryShowController::class)->name('show');

        // Создание категории
        Route::get('/create', [BlogCategoryCreateController::class, 'form'])->name('create.form');
        Route::post('/create', [BlogCategoryCreateController::class, 'create'])->name('create');

        // Редактирование категории
        Route::get('/edit/{category}', [BlogCategoryUpdateController::class, 'form'])->name('edit.form');
        Route::patch('/edit/{category}', [BlogCategoryUpdateController::class, 'edit'])->name('edit');

        // Удаление категории
        Route::get('/delete/{category}', [BlogCategoryDeleteController::class, 'confirm'])->name('delete.confirm');
        Route::patch('/delete/{category}', [BlogCategoryDeleteController::class, 'remove'])->name('delete');

        // AJAX-переключатель статуса
        Route::get('/ajax/status/{category}', BlogCategoryStatusController::class)->name('ajax.status');
    });
});
