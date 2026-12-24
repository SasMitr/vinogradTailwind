<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Models\Shop\Ignore;
use App\Models\Shop\Order\Order;
use App\Services\Order\OrderDuplicateService;
use App\Services\Order\OrdersMergeService;
use App\Support\Transaction;

class OrdersMergeController extends Controller
{
    public function confirm(Order $targetOrder, Order $sourceOrder) :array
    {
        return [
            'success' => [
                'body' => view('admin.shop.order.partials.confirm', [
                    'route' => route('admin.orders.ajax.merge.create', [$targetOrder, $sourceOrder]),
                    'text' => 'Обьединить заказы',
                    'module' => 'redirect'
                ])->render(),
                'header' => 'Добавить заказ №: ' . $sourceOrder->id . 'к заказу №: ' . $targetOrder->id
            ]
        ];
    }

    public function create(Order $targetOrder, Order $sourceOrder, OrdersMergeService $mergeService) :array
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($targetOrder, $sourceOrder, $mergeService) {

            $mergeService->merge($targetOrder, $sourceOrder);

            return [
                'success' =>  route('admin.orders.order', $targetOrder)
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
