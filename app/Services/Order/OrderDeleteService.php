<?php

namespace App\Services\Order;

use App\Models\Shop\Order\Order;
use App\Services\ModificationProductService;

class OrderDeleteService
{
    public function delete(Order $order, bool $restoreStock = true): void
    {

        // Возвращаем товары на склад только если это обычное удаление, а не слияние заказов
        if ($restoreStock) {
            new ModificationProductService($order)->remove();
        }

        $order->items()->delete();
        $order->delivery()->delete();
        $order->correspondences()->delete();

        $order->delete();
    }
}
