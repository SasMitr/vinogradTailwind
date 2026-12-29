<?php

use App\Http\Controllers\Admin\Shop\Ignor\AddIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\CreateIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\IndexIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\ToggleStatusIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\UpdateIgnorController;
use Illuminate\Support\Facades\Route;

Route::as('ignores.')->prefix('ignores')->group(function () {
    Route::get('/', IndexIgnorController::class)->name('index');
    Route::get('/toggle-status/{ignor_id}', ToggleStatusIgnorController::class)->name('toggle.status');

    Route::get('/add/{order}', [AddIgnorController::class, 'form'])->name('add.form');
    Route::patch('/add', [AddIgnorController::class, 'store'])->name('add');

    Route::get('/create', [CreateIgnorController::class, 'form'])->name('create.form');
    Route::patch('/create', [CreateIgnorController::class, 'create'])->name('create');

    Route::get('/update/{ignor}', [UpdateIgnorController::class, 'form'])->name('update.form');
    Route::patch('/update/{ignor}', [UpdateIgnorController::class, 'update'])->name('update');
});
