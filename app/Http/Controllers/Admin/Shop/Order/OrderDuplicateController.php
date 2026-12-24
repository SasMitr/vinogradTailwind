<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Models\Shop\Ignore;
use App\Models\Shop\Order\Order;
use App\Services\Order\OrderDuplicateService;
use App\Support\Transaction;

class OrderDuplicateController extends Controller
{
    public function confirm(Order $order) :array
    {
        return [
            'success' => [
                'body' => view('admin.shop.order.partials.confirm', [
                    'route' => route('admin.orders.ajax.duplicate.create', $order),
                    'text' => 'Повторить заказ',
                    'module' => 'createOrder'
                ])->render(),
                'header' => 'Повторить заказ'
            ]
        ];
    }

    public function create(Order $order) :array
    {
        $transaction = new Transaction();
        $transaction->setAction(function ()  use ($order) {

            Ignore::isIgnore($order->contact->email, $order->contact->phone);

            $order = (new OrderDuplicateService)->duplicate($order);

            return [
                'success' =>  route('admin.orders.order', $order)
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
