<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Models\Shop\Ignore;
use App\Models\Shop\Order\Order;
use App\Services\Order\OrderDeleteService;
use App\Services\Order\OrderDuplicateService;
use App\Support\Transaction;

class OrderDeleteController extends Controller
{
    public function confirm(Order $order) :array
    {
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.orders.ajax.remove', $order),
                    'text' => 'Удалить заказ №: ' . $order->id . '?',
                    'module' => 'redirect',
                ])->render(),
                'header' => 'Удаление заказа №: ' . $order->id . '?',
            ]
        ];
    }

    public function remove(Order $order) :array
    {
        $transaction = new Transaction();
        $transaction->setAction(function ()  use ($order) {

            new OrderDeleteService()->delete($order);

            return [
                'success' =>  route('admin.orders.index')
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
