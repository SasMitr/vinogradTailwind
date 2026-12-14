<?php

namespace App\Http\Controllers\Admin\Shop\OrderItem;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Order\OrdersItemUpdateRequest;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Order\OrderItem;
use App\Services\OrderItemService;
use App\Support\Transaction;

class OrderItemUpdateController extends Controller
{
    public function __invoke(OrdersItemUpdateRequest $request, OrderItemService $service, Order $order)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request, $order, $service) {
            $request->quantity == 0
                ? $service->deleteItem($request, $order)
                : $service->updateItem($request, $order);

            $items = OrderItem::getOrderSortedByItems($order);
            $quantityByModifications = OrderItem::getQuantityByModifications($items);

            return ['success' =>
                [
                    'order_table' => view('admin.shop.order.partials.order-table', compact('items', 'quantityByModifications', 'order'))->render(),
                ]
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
