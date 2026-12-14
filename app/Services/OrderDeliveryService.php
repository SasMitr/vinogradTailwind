<?php

namespace App\Services;

use App\Models\DTO\CustomerData;
use App\Models\DTO\DeliveryOrderData;
use App\Models\Shop\DeliveryMethod;
use App\Models\Shop\Order\DeliveryData;
use App\Models\Shop\Order\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderDeliveryService
{
    private function newDeliveryData($request)
    {
        $per = new DeliveryData($request->input('delivery.method'));
        $per->setAddress($request->input('delivery.index'), $request->input('delivery.address'));
        $per->setWeight($this->cart->getWeight());
        return $per;
    }

    public function setDeliveryData(Order $order): DeliveryOrderData
    {
        $deliveryDto = DeliveryOrderData::fromOrder($order);

//      Обновляем или создаем запись в таблице delivery
        $order->delivery()->updateOrCreate(
            ['order_id' => $order->id],
            $deliveryDto->toArray()
        );
        return $deliveryDto;
    }

//    private function updateDeliveryData(Request $request, Order $order): DeliveryData
//    {
//        $delivery = new DeliveryData($request->input('delivery.method_id'));
//        $delivery->setAddress(
//            $request->input('delivery.postal_code'),
//            $request->input('delivery.address')
//        );
//        $delivery->setWeight($order->getWeight());
////        dd($delivery);
//        return $delivery;
//    }
//
//    public function deliveryUpdate(Request $request, Order $order): Order
//    {
//        $order->delivery = $this->updateDeliveryData($request, $order);
//        $order->save();
//        return $order;
//    }

    public function update(Order $order, Request $request): Order
    {
        $deliveryDto = DeliveryOrderData::fromRequest($request, $order);

        // 1. Обновляем или создаем запись в таблице delivery
        $order->delivery()->updateOrCreate(
            ['order_id' => $order->id],
            $deliveryDto->toArray()
        );

        // 2. Обновляем name у зарегистрированного юзера или гостевого заказчика
        $name = $request->input('customer.name');

        if ($order->user) {
            $order->user->update(['name' => $name]);
        } elseif ($order->customer) {
            $order->customer->update(['name' => $name]);
        }

        return $order->fresh(['delivery', 'user.profile', 'customer']);
    }
}
