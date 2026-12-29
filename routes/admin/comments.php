<?php

use App\Http\Controllers\Admin\Comment\CommentDeleteController;
use App\Http\Controllers\Admin\Comment\CommentEditController;
use App\Http\Controllers\Admin\Comment\CommentIndexController;
use App\Http\Controllers\Admin\Comment\CommentShowController;
use App\Http\Controllers\Admin\Comment\CommentToggleStatusController;
use Illuminate\Support\Facades\Route;

Route::as('comments.')->prefix('comments')->group(function () {
    Route::get('/', CommentIndexController::class)->name('index');

    Route::get('/toggle-status/{comment}', CommentToggleStatusController::class)->name('toggle.status');

    Route::get('/delete/{comment}', [CommentDeleteController::class, 'confirm'])->name('delete.confirm');
    Route::patch('/delete/{comment}', [CommentDeleteController::class, 'remove'])->name('delete');

    Route::get('/edit/{comment}', [CommentEditController::class, 'form'])->name('edit.form');
    Route::patch('/edit/{comment}', [CommentEditController::class, 'update'])->name('edit');

    Route::get('/show/{comment}', CommentShowController::class)->name('show');
});
