<?php

use App\Http\Controllers\Admin\Shop\Page\CreatePageController;
use App\Http\Controllers\Admin\Shop\Page\IndexPageController;
use App\Http\Controllers\Admin\Shop\Page\RemovePageController;
use App\Http\Controllers\Admin\Shop\Page\ShowPageController;
use App\Http\Controllers\Admin\Shop\Page\SortPageController;
use App\Http\Controllers\Admin\Shop\Page\ToggleStatusPageController;
use App\Http\Controllers\Admin\Shop\Page\UpdatePageController;
use Illuminate\Support\Facades\Route;

Route::as('page.')->prefix('pages')->group(function () {
    Route::get('/', IndexPageController::class)->name('index');

    Route::get('/show/{page}', ShowPageController::class)->name('show');

    Route::get('/create', [CreatePageController::class, 'form'])->name('create.form');
    Route::patch('/create', [CreatePageController::class, 'create'])->name('create');

    Route::get('/edit/{page}', [UpdatePageController::class, 'form'])->name('update.form');
    Route::patch('/edit/{page}', [UpdatePageController::class, 'update'])->name('update');

    Route::get('/remove/{page}', [RemovePageController::class, 'confirm'])->name('confirm');
    Route::patch('/remove/{page}', [RemovePageController::class, 'remove'])->name('remove');

    Route::get('/toggle-status/{page}', ToggleStatusPageController::class)->name('toggle.status');

    Route::patch('/move-up/{page}', [SortPageController::class, 'up'])->name('move.up');
    Route::patch('/move-down/{page}', [SortPageController::class, 'down'])->name('move.down');
});
