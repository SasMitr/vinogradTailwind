<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Order\OrderDeliveryUpdateRequest;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Models\Shop\DeliveryMethod;
use App\Models\Shop\Ignore;
use App\Models\Shop\Order\Order;
use App\Services\Order\OrderCustomerUpdateService;
use App\Services\OrderDeliveryService;
use App\Support\Transaction;

class OrdersDeliveryUpdateController extends Controller
{
    public function show(DeliveryMethod $delivery, Order $order) :array
    {
        return [
            'success' => [
                'body' => view('admin.shop.order.partials.delivery_update_form', ['delivery' => $delivery, 'order' => $order])->render(),
                'header' => $delivery->name
            ]
        ];
    }

    public function update(OrderDeliveryUpdateRequest $request, Order $order) :array
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request, $order) {

            $order = (new OrderDeliveryService)->update($order, $request);

            return [
                'success' => view('admin.shop.order.partials.delivery_data', ['order' => $order])->render(),
                'orderCost' => $order->getTotalCost()->__toString(),
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
