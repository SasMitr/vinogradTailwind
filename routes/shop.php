<?php

use App\Http\Controllers\Web\Shop\CategoryController;
use App\Http\Controllers\Web\Shop\IndexController;
use App\Http\Controllers\Web\Shop\ProductController;
use Illuminate\Support\Facades\Route;

// middleware('web')
// as('shop.')

Route::get('/', IndexController::class)->name('home');
Route::get('/category.html', CategoryController::class)->name('category');
Route::get('/category/page-{page}.html', CategoryController::class)->where(['page' => '[0-9]+'])->name('category.page');

Route::get('/category_filter.html', [CategoryController::class, 'filter'])->name('category.filter');
Route::get('/category_filter/page-{page}.html', [CategoryController::class, 'filter'])->where(['page' => '[0-9]+'])->name('category.filter.page');

Route::get('/category/{slug}.html', [CategoryController::class, 'category'])->where(['slug' => '[a-z0-9_-]+'])->name('category.category');
Route::get('/category/{slug}/page-{page}.html', [CategoryController::class, 'category'])->where(['slug' => '[a-z0-9_-]+', 'page' => '[0-9]+'])->name('category.category.page');

Route::get('/country/{slug}.html', [CategoryController::class, 'country'])->where(['slug' => '[a-z0-9_-]+'])->name('category.country');
Route::get('/country/{slug}/page-{page}.html', [CategoryController::class, 'country'])->where(['slug' => '[a-z0-9_-]+', 'page' => '[0-9]+'])->name('category.country.page');

Route::get('/selection/{slug}.html', [CategoryController::class, 'selection'])->where(['slug' => '[a-z0-9_-]+'])->name('category.selection');
Route::get('/selection/{slug}/page-{page}.html', [CategoryController::class, 'selection'])->where(['slug' => '[a-z0-9_-]+', 'page' => '[0-9]+'])->name('category.selection.page');

Route::get('/product/{product:slug}.html', ProductController::class)->name('product');
