<?php

namespace App\Services\Order;

use App\Models\Shop\Order\Order;
use App\Status\Status;

class OrderDuplicateService
{
    public function duplicate(Order $order): Order
    {
        // 1. Клонируем сам заказ (user_id и customer_id скопируются автоматически)
        $newOrder = $order->replicate([
            'created_at',
            'completed_at',
            'cost',
            'note',
            'admin_note',
            'current_status',
            'track_code',
            'statuses_json',
            'print_count',
            'date_build'
        ]);

        $newOrder->current_status = Status::NEW;
        $newOrder->created_at = time();
        $newOrder->statuses_json = [ new Status(Status::NEW, time()) ];
        $newOrder->save();

        // 2. Дублируем связь 1 к 1 с таблицей delivery
        // Используем getRelationValue('delivery'), чтобы обойти возможный конфликт с колонкой
        $sourceDelivery = $order->getRelationValue('delivery') ?? $order->delivery()->first();

        if ($sourceDelivery) {
            $newDelivery = $sourceDelivery->replicate([
                'order_id',
                'weight',
                'cost',
            ]);

            $newDelivery->order_id = $newOrder->id;
            $newDelivery->save();
        }

        return $newOrder->fresh(['user.profile', 'customer', 'delivery']);
    }
}

