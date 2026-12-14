<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Order\CreateOrderRequest;
use App\Models\Shop\Ignore;
use App\Services\Order\OrderCreateService;

use App\Status\Status;
use App\Support\Transaction;

class OrderCreateController extends Controller
{
    public function form ($status): array
    {
        return [
            'success' => [
                'body' => view('admin.shop.order.partials.create_order_customer_form', ['status' => $status])->render(),
                'header' => $status == Status::NEW ? 'Создание нового заказа' : 'Создание предварительного заказа'
            ]
        ];

    }

    public function create (CreateOrderRequest $request, $status): array
    {
        $transaction = new Transaction();
        $transaction->setAction(function ()  use ($request, $status) {

            Ignore::isIgnore($request->input('customer.email'), $request->input('customer.phone'));

            $order = (new OrderCreateService)->create($request, $status);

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
