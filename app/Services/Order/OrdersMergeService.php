<?php

namespace App\Services\Order;

use App\Models\DTO\DeliveryOrderData;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Order\OrderItem;
use InvalidArgumentException;

class OrdersMergeService
{
    public function __construct(
        private readonly OrderDeleteService $deleteOrderService,
    ) {}

    public function merge(Order $targetOrder, Order $sourceOrder): Order
    {
        if ($targetOrder->id === $sourceOrder->id) {
            throw new InvalidArgumentException('Нельзя объединить заказ с самим собой.');
        }
            $targetItems = OrderItem::query()
                ->where('order_id', $targetOrder->id)
                ->lockForUpdate()
                ->get()
                ->keyBy(fn (OrderItem $item) => $this->makeItemKey($item));

            $sourceItems = OrderItem::query()
                ->where('order_id', $sourceOrder->id)
                ->lockForUpdate()
                ->get();

            foreach ($sourceItems as $sourceItem) {
                $key = $this->makeItemKey($sourceItem);

                if ($targetItems->has($key)) {
                    /** @var OrderItem $existingItem */
                    $existingItem = $targetItems->get($key);
                    $existingItem->increment('quantity', $sourceItem->quantity);

                    $sourceItem->delete();
                } else {
                    $sourceItem->update(['order_id' => $targetOrder->id]);
                    $targetItems->put($key, $sourceItem);
                }
            }

            // Удаляем присоединяемый заказ и все его оставшиеся связи через DeleteOrderService без возврата остатков
            $this->deleteOrderService->delete($sourceOrder, restoreStock: false);

            // Обновляем в памяти список позиций основного заказа после слияния
            $targetOrder->load('items');

            // Вызываем существующий метод fromOrder для пересчёта веса и стоимости доставки
            $deliveryDto = DeliveryOrderData::fromOrder($targetOrder);

            if ($deliveryDto) {
                $targetOrder->delivery()->updateOrCreate(
                    ['order_id' => $targetOrder->id],
                    $deliveryDto->toArray()
                );
            }

            return $targetOrder->fresh(['items', 'delivery', 'user.profile', 'customer']);
    }

    private function makeItemKey(OrderItem $item): string
    {
        return "{$item->product_id}:{$item->modification_id}";
    }
}
