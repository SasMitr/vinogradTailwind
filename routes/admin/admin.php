<?php

// Префикс /admin, имена admin.* и middleware is-admin задаются в bootstrap/app.php.
// Крупные разделы подключаются из отдельных файлов этой же директории.

use App\Http\Controllers\Admin\Print\PrintsController;
use App\Http\Controllers\Admin\Shop\CKeditor\CKeditorUploadImageController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardIndexController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardModificationController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardOrderedController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardToastrController;
use App\Http\Controllers\Admin\Shop\Messages\MessageDeleteController;
use App\Http\Controllers\Admin\Shop\Messages\MessageOrdersController;
use App\Http\Controllers\Admin\Shop\Messages\MessageReplyController;
use App\Http\Controllers\Admin\Shop\Messages\MessagesIndexController;
use App\Http\Controllers\Admin\Shop\Messages\MessageShowController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\AddModificationProductController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\CreateModificationProductController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\UpdateModificationProductController;
use App\Http\Controllers\Admin\Shop\Product\ProductExcelController;
use App\Http\Controllers\Admin\Shop\User\UserOrdersController;
use App\Http\Controllers\Admin\Shop\User\UsersIndexController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/product.php';
require __DIR__.'/modification.php';
require __DIR__.'/delivery.php';
require __DIR__.'/page.php';
require __DIR__.'/category.php';
require __DIR__.'/blog.php';
require __DIR__.'/comments.php';
require __DIR__.'/orders.php';
require __DIR__.'/ignores.php';

Route::as('dashboard.')->prefix('dashboard')->group(function (){
    Route::get('/sorts', DashboardIndexController::class)->name('index');
    Route::get('/product-modification-product', DashboardModificationController::class)->name('product-modification-product');
    Route::get('/ordered', DashboardOrderedController::class)->name('ordered');
    Route::get('/toastr', DashboardToastrController::class)->name('toastr');
});

Route::as('modification-product.')->prefix('modification-product')->group(function () {
    Route::get('/add-for-product/{product_id}', AddModificationProductController::class)->name('create.for.product.show');
    Route::patch('/create-for-product', CreateModificationProductController::class)->name('create.for.product');
    Route::post('/update-for-product/{modification_id}', UpdateModificationProductController::class)->name('update.for.product');
});

Route::as('messages.')->prefix('messages')->group(function () {
    Route::get('/', MessagesIndexController::class)->name('index');
    Route::delete('/delete', MessageDeleteController::class)->name('delete');
    Route::get('/{message}/orders', MessageOrdersController::class)->name('orders')->whereNumber('message');
    Route::get('/{message}', MessageShowController::class)->name('show')->whereNumber('message');
    Route::post('/{message}/reply', MessageReplyController::class)->name('reply')->whereNumber('message');
});

Route::as('users.')->prefix('users')->group(function () {
    Route::get('/', UsersIndexController::class)->name('index');

    Route::get('/orders/{user}', UserOrdersController::class)->name('orders');
});

Route::as('excel.')->prefix('excel')->group(function () {
    Route::as('product.')->prefix('product')->group(function () {
        Route::get('/', [ProductExcelController::class, 'index'])->name('index');
        Route::get('/export', [ProductExcelController::class, 'export'])->name('export');
        Route::post('/import', [ProductExcelController::class, 'import'])->name('import');
    });
});

Route::as('print.')->prefix('print')->group(function () {
    Route::get('/order/{order}', [PrintsController::class, 'printOrder'])->name('order');
    Route::get('/order/cn-22/{order}', [PrintsController::class, 'cn22'])->name('cn-22');
});

Route::as('ckeditor.')->prefix('ckeditor')->group(function () {
    Route::post('/upload-image', CKeditorUploadImageController::class)->name('upload.image');
});

Route::as('support.')->prefix('support')->group(function () {
    Route::get('/user-migrate', [SupportController::class, 'userMigrate'])->name('user.migrate');
    Route::get('/order-migrate', [SupportController::class, 'orderMigrate'])->name('order.migrate');
    Route::get('/delivery-migrate', [SupportController::class, 'deliveryMigrate'])->name('delivery.migrate');
});
