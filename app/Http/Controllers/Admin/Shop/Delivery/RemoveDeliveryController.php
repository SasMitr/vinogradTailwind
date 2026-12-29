<?php

namespace App\Http\Controllers\Admin\Shop\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Shop\DeliveryMethod;
use App\Support\Transaction;

class RemoveDeliveryController extends Controller
{
    public function confirm(DeliveryMethod $delivery) :array
    {
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.delivery.remove', $delivery),
                    'method' => 'delete',
                    'text' => 'Удалить метод доставки',
                    'module' => 'redirect'
                ])->render(),
                'header' => 'Удаление метода доставки - ' . $delivery->name
            ]
        ];
    }

    public function remove(DeliveryMethod $delivery) :array
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($delivery) {
            $delivery->remove();
            return [
                'success' =>  route('admin.delivery.index')
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
