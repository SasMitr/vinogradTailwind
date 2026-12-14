<?php

use App\Http\Controllers\Admin\Blog\BlogCategoryController;
use App\Http\Controllers\Admin\Blog\BlogCommentController;
use App\Http\Controllers\Admin\Blog\BlogPostController;
use App\Http\Controllers\Admin\Shop\Category\CategoryIndexController;
use App\Http\Controllers\Admin\Shop\CKeditor\CKeditorUploadImageController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardIndexController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardModificationController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardOrderedController;
use App\Http\Controllers\Admin\Shop\Dashboard\DashboardToastrController;
use App\Http\Controllers\Admin\Shop\Ignor\AddIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\CreateIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\IndexIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\ToggleStatusIgnorController;
use App\Http\Controllers\Admin\Shop\Ignor\UpdateIgnorController;
use App\Http\Controllers\Admin\Shop\Messages\MessegesIndexController;
use App\Http\Controllers\Admin\Shop\Modification\CreateModificationController;
use App\Http\Controllers\Admin\Shop\Modification\IndexModificationController;
use App\Http\Controllers\Admin\Shop\Modification\RemoveModificationController;
use App\Http\Controllers\Admin\Shop\Modification\UpdateModificationController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\AddModificationProductController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\CreateModificationProductController;
use App\Http\Controllers\Admin\Shop\ModificationProduct\UpdateModificationProductController;
use App\Http\Controllers\Admin\Shop\Order\OrderCreateController;
use App\Http\Controllers\Admin\Shop\Order\OrderDuplicateController;
use App\Http\Controllers\Admin\Shop\Order\OrderCopyController;
use App\Http\Controllers\Admin\Shop\Order\OrderIndexController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCurrencyController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCustomerUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDateBuildController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDeliveryUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrderSendMessageController;
use App\Http\Controllers\Admin\Shop\Order\OrderShowController;
use App\Http\Controllers\Admin\Shop\Order\OrdersAdminNoteController;
use App\Http\Controllers\Admin\Shop\Order\OrdersSelectStatusController;
use App\Http\Controllers\Admin\Shop\Order\OrdersTreckCodeController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemAddController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemUpdateController;
use App\Http\Controllers\Admin\Shop\Product\ProductCommentsIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductCreateController;
use App\Http\Controllers\Admin\Shop\Product\ProductIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductRemoveImgGallery;
use App\Http\Controllers\Admin\Shop\Product\ProductResetCatalogController;
use App\Http\Controllers\Admin\Shop\Product\ProductSimilarController;
use App\Http\Controllers\Admin\Shop\Product\ProductToggleStatusController;
use App\Http\Controllers\Admin\Shop\Product\ProductUpdateController;
use App\Http\Controllers\Admin\Shop\User\UsersIndexController;
use App\Http\Controllers\SupportController;
use App\Http\Middleware\OrderIsNotClose;
use Illuminate\Support\Facades\Route;

// prefix('admin')
// as('admin.')

Route::as('dashboard.')->prefix('dashboard')->group(function (){
    Route::get('/sorts', DashboardIndexController::class)->name('index');
    Route::get('/product-modification-product', DashboardModificationController::class)->name('product-modification-product');
    Route::get('/ordered', DashboardOrderedController::class)->name('ordered');
    Route::get('/toastr', DashboardToastrController::class)->name('toastr');
});

Route::as('product.')->prefix('product')->group(function () {
    Route::get('/index/{status?}', ProductIndexController::class)->name('index');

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

Route::as('modification.')->prefix('modification')->group(function () {
    Route::get('/', IndexModificationController::class)->name('index');

    Route::get('/create', [CreateModificationController::class, 'form'])->name('create.form');
    Route::patch('/create', [CreateModificationController::class, 'create'])->name('create');

    Route::get('/update/{modification}', [UpdateModificationController::class, 'form'])->name('update.form');
    Route::patch('/update/{modification}', [UpdateModificationController::class, 'update'])->name('update');

    Route::delete('/remove/{modification}', RemoveModificationController::class)->name('remove');
});

Route::as('modification-product.')->prefix('modification-product')->group(function () {
    Route::get('/add-for-product/{product_id}', AddModificationProductController::class)->name('create.for.product.show');
    Route::patch('/create-for-product', CreateModificationProductController::class)->name('create.for.product');
    Route::post('/update-for-product/{modification_id}', UpdateModificationProductController::class)->name('update.for.product');
});

Route::as('category.')->prefix('category')->group(function () {
    Route::get('/', CategoryIndexController::class)->name('index');
});

Route::as('blog.')->prefix('blog')->group(function () {
    Route::get('/posts', BlogPostController::class)->name('posts');
    Route::get('/category', BlogCategoryController::class)->name('categories');
    Route::get('/comments', BlogCommentController::class)->name('comments');
});

Route::as('orders.')->prefix('orders')->group(function () {
    Route::get('/{status?}', OrderIndexController::class)->name('index');
    Route::get('/order/{order}', OrderShowController::class)->name('order');

    Route::prefix('ajax')->as('ajax.')->group(function () {
        Route::patch('/admin-note/{order}', OrdersAdminNoteController::class)->name('admin-note');
        Route::get('/copy-order/{order}', OrderCopyController::class)->name('copy-order');

        Route::get('/create-order/{status}', [OrderCreateController::class, 'form'])->name('create-order.form');
        Route::patch('/create-order/{status}', [OrderCreateController::class, 'create'])->name('create-order');

        Route::middleware(OrderIsNotClose::class)->group(function () {
            Route::patch('/date_build/{order}', OrdersDateBuildController::class)->name('date_build');

            Route::patch('/select_status/{order}', OrdersSelectStatusController::class)->name('select_status');

            Route::patch('/status-treck-code/{order}', [OrdersTreckCodeController::class, 'statusTreckCode'])->name('status-treck-code');
            Route::patch('/treck-code/{order}', [OrdersTreckCodeController::class, 'treckCode'])->name('treck-code');

            Route::patch('/currency/{order}', OrdersCurrencyController::class)->name('currency')->middleware(OrderIsNotClose::class);

            Route::get('/delivery/{delivery}/order/{order}', [OrdersDeliveryUpdateController::class, 'show'])->name('delivery-form');
            Route::patch('/delivery-update/{order}', [OrdersDeliveryUpdateController::class, 'update'])->name('delivery-update');

            Route::get('/customer-order/{order}', [OrdersCustomerUpdateController::class, 'show'])->name('customer-form');
            Route::patch('/customer-update/{order}', [OrdersCustomerUpdateController::class, 'update'])->name('customer-update');

            Route::patch('/order-item-update/{order}', OrderItemUpdateController::class)->name('order_item_update');

            Route::get('/order-item-add/{order}', [OrderItemAddController::class, 'show'])->name('order_item_add_form');
            Route::patch('/order-item-add/{order}', [OrderItemAddController::class, 'add'])->name('order_item_add');

            Route::get('/duplicate/{order}', [OrderDuplicateController::class, 'form'])->name('duplicate.form');
            Route::patch('/duplicate/{order}', [OrderDuplicateController::class, 'create'])->name('duplicate.create');

            Route::post('/order-send-message/{order}', OrderSendMessageController::class)->name('order_send_message');
        });
    });
});

Route::as('messages.')->prefix('messages')->group(function () {
    Route::get('/', MessegesIndexController::class)->name('index');
});

Route::as('users.')->prefix('users')->group(function () {
    Route::get('/', UsersIndexController::class)->name('index');
});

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

//Route::as('repeat.')->prefix('repeat')->group(function () {
//    Route::get('/{order_id}', [OrderDuplicateController::class, 'form'])->name('form');
//    Route::patch('/add', [OrderDuplicateController::class, 'create'])->name('create');
//});

Route::as('ckeditor.')->prefix('ckeditor')->group(function () {
    Route::post('/upload-image', CKeditorUploadImageController::class)->name('upload.image');
});
Route::as('support.')->prefix('support')->group(function () {
    Route::get('/user-migrate', [SupportController::class, 'userMigrate'])->name('user.migrate');
    Route::get('/order-migrate', [SupportController::class, 'orderMigrate'])->name('order.migrate');
    Route::get('/delivery-migrate', [SupportController::class, 'deliveryMigrate'])->name('delivery.migrate');
});


