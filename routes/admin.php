<?php

use App\Http\Controllers\Admin\Blog\Category\BlogCategoryCreateController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryDeleteController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryIndexController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryShowController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryStatusController;
use App\Http\Controllers\Admin\Blog\Category\BlogCategoryUpdateController;
use App\Http\Controllers\Admin\Blog\Comment\BlogCommentController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostCreateController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostDeleteController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostUpdateController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostFeaturedController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostIndexController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostShowController;
use App\Http\Controllers\Admin\Blog\Post\BlogPostStatusController;
use App\Http\Controllers\Admin\Comment\CommentDeleteController;
use App\Http\Controllers\Admin\Comment\CommentEditController;
use App\Http\Controllers\Admin\Comment\CommentIndexController;
use App\Http\Controllers\Admin\Comment\CommentShowController;
use App\Http\Controllers\Admin\Comment\CommentToggleStatusController;
use App\Http\Controllers\Admin\Print\PrintsController;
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
use App\Http\Controllers\Admin\Shop\Order\OrderCopyController;
use App\Http\Controllers\Admin\Shop\Order\OrderCreateController;
use App\Http\Controllers\Admin\Shop\Order\OrderDeleteController;
use App\Http\Controllers\Admin\Shop\Order\OrderDuplicateController;
use App\Http\Controllers\Admin\Shop\Order\OrderIndexController;
use App\Http\Controllers\Admin\Shop\Order\OrdersAdminNoteController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCurrencyController;
use App\Http\Controllers\Admin\Shop\Order\OrdersCustomerUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDateBuildController;
use App\Http\Controllers\Admin\Shop\Order\OrdersDeliveryUpdateController;
use App\Http\Controllers\Admin\Shop\Order\OrderSendMessageController;
use App\Http\Controllers\Admin\Shop\Order\OrderShowController;
use App\Http\Controllers\Admin\Shop\Order\OrdersMergeController;
use App\Http\Controllers\Admin\Shop\Order\OrdersSelectStatusController;
use App\Http\Controllers\Admin\Shop\Order\OrdersTreckCodeController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemAddController;
use App\Http\Controllers\Admin\Shop\OrderItem\OrderItemUpdateController;
use App\Http\Controllers\Admin\Shop\Product\ProductCommentsIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductCreateController;
use App\Http\Controllers\Admin\Shop\Product\ProductExcelController;
use App\Http\Controllers\Admin\Shop\Product\ProductIndexController;
use App\Http\Controllers\Admin\Shop\Product\ProductRemoveImgGallery;
use App\Http\Controllers\Admin\Shop\Product\ProductResetCatalogController;
use App\Http\Controllers\Admin\Shop\Product\ProductShowController;
use App\Http\Controllers\Admin\Shop\Product\ProductSimilarController;
use App\Http\Controllers\Admin\Shop\Product\ProductToggleStatusController;
use App\Http\Controllers\Admin\Shop\Product\ProductUpdateController;
use App\Http\Controllers\Admin\Shop\User\UserOrdersController;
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
//        Route::patch('/ajax/featured/{post}', BlogPostFeaturedController::class)->name('ajax.featured');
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

// Комментарии (унифицированные: статьи + товары): admin.comments.*
Route::as('comments.')->prefix('comments')->group(function () {
    Route::get('/', CommentIndexController::class)->name('index');

    Route::get('/toggle-status/{comment}', CommentToggleStatusController::class)->name('toggle.status');

    Route::get('/delete/{comment}', [CommentDeleteController::class, 'confirm'])->name('delete.confirm');
    Route::patch('/delete/{comment}', [CommentDeleteController::class, 'remove'])->name('delete');

    Route::get('/edit/{comment}', [CommentEditController::class, 'form'])->name('edit.form');
    Route::patch('/edit/{comment}', [CommentEditController::class, 'update'])->name('edit');

    Route::get('/show/{comment}', CommentShowController::class)->name('show');
});

Route::as('orders.')->prefix('orders')->group(function () {
    Route::get('/{status?}', OrderIndexController::class)->name('index');
    Route::get('/order/{order}', OrderShowController::class)->name('order');

    Route::prefix('ajax')->as('ajax.')->group(function () {
        Route::patch('/admin-note/{order}', OrdersAdminNoteController::class)->name('admin-note');
        Route::get('/copy-order/{order}', OrderCopyController::class)->name('copy-order');

        Route::get('/create-order/{status}', [OrderCreateController::class, 'form'])->name('create-order.form');
        Route::patch('/create-order/{status}', [OrderCreateController::class, 'create'])->name('create-order');

        Route::get('/duplicate/{order}', [OrderDuplicateController::class, 'confirm'])->name('duplicate.confirm');
        Route::patch('/duplicate/{order}', [OrderDuplicateController::class, 'create'])->name('duplicate.create');

        Route::get('/merge/{targetOrder}/source/{sourceOrder}', [OrdersMergeController::class, 'confirm'])->name('merge.confirm');
        Route::patch('/merge/{targetOrder}/source/{sourceOrder}', [OrdersMergeController::class, 'create'])->name('merge.create');

        Route::get('/remove/order/{order}', [OrderDeleteController::class, 'confirm'])->name('remove.confirm');
        Route::patch('/remove/order/{order}', [OrderDeleteController::class, 'remove'])->name('remove');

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

            Route::post('/order-send-message/{order}', OrderSendMessageController::class)->name('order_send_message');
        });
    });
});

Route::as('messages.')->prefix('messages')->group(function () {
    Route::get('/', MessegesIndexController::class)->name('index');
});

Route::as('users.')->prefix('users')->group(function () {
    Route::get('/', UsersIndexController::class)->name('index');

    Route::get('/orders/{user}', UserOrdersController::class)->name('orders');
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


