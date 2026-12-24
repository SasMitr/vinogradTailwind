<?php

namespace App\Services;

use App\Models\Shop\ModificationProduct;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Order\OrderItem;
use Illuminate\Database\Eloquent\Collection;

readonly class ModificationProductService
{
    public function __construct(private Order $order) {}

    public function handler (string $action, Collection|array $items, int $quantity = null): void
    {
        if(!$this->order->isPreliminsry()) {
            foreach ($items as $item) {
                $this->$action($item, $quantity ?: $item->quantity);
                $item->modification->save();
            }
        }
    }

    public function transitionToPre(Collection $items): void
    {
        foreach ($items as $item) {
            $this->returnQuantity($item, $item->quantity);
            $this->returnInStock($item, $item->quantity);
            $item->modification->save();
        }
    }

    public function remove(): void
    {
        if (!$this->order->isCompleted() && !$this->order->isPreliminsry() && !$this->order->isCancelled() && !$this->order->isCancelledByCustomer()) {
            foreach ($this->order->items as $item){
                $this->returnQuantity($item, $item->quantity);
                $this->returnInStock($item, $item->quantity);
                $item->modification->save();
            }
        }
    }

    private function returnQuantity(OrderItem $item, $quantity): void
    {
        $item->modification->returnQuantity($quantity);
    }

    private function checkoutQuantity($item, $quantity): void
    {
        $item->modification->checkout($quantity, $this->order->isPreliminsry());
    }

    private function returnInStock ($item, $quantity): void
    {
        if($this->order->isGistoryFormed()) {
            $item->modification->returnInStock($quantity);
        }
    }

    private function checkoutInStock($item, $quantity): void
    {
        if($this->order->isGistoryFormed()) {
            $item->modification->checkoutInStock($quantity);
        }
    }
}
