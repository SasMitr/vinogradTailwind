<?php

use App\Http\Controllers\Admin\Shop\Modification\CreateModificationController;
use App\Http\Controllers\Admin\Shop\Modification\IndexModificationController;
use App\Http\Controllers\Admin\Shop\Modification\RemoveModificationController;
use App\Http\Controllers\Admin\Shop\Modification\UpdateModificationController;
use Illuminate\Support\Facades\Route;

Route::as('modification.')->prefix('modification')->group(function () {
    Route::get('/', IndexModificationController::class)->name('index');

    Route::get('/create', [CreateModificationController::class, 'form'])->name('create.form');
    Route::patch('/create', [CreateModificationController::class, 'create'])->name('create');

    Route::get('/update/{modification}', [UpdateModificationController::class, 'form'])->name('update.form');
    Route::patch('/update/{modification}', [UpdateModificationController::class, 'update'])->name('update');

    Route::get('/remove/{modification}', [RemoveModificationController::class, 'confirm'])->name('confirm');
    Route::patch('/remove/{modification}', [RemoveModificationController::class, 'remove'])->name('remove');
});
