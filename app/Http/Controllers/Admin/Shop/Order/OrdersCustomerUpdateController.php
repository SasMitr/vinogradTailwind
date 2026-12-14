<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Order\OrderCustomerUpdateRequest;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Models\Shop\DeliveryMethod;
use App\Models\Shop\Ignore;
use App\Models\Shop\Order\Order;
use App\Services\Order\OrderCustomerUpdateService;
use App\Services\OrderDeliveryService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class OrdersCustomerUpdateController extends Controller
{
    public function show(Order $order): array
    {
        return [
            'success' => [
                'body' => view('admin.shop.order.partials.customer_update_form', ['order' => $order])->render(),
                'header' => 'Правим Юзера ' . $order->contact->name
            ]
        ];
    }

    public function update(OrderCustomerUpdateRequest $request, Order $order)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $order) {

            $order = (new OrderCustomerUpdateService)->update($order, $request);
//            dd($request->all(), $order);
            return [
                'success' => view('admin.shop.order.partials.customer_contact', ['order' => $order])->render()
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
