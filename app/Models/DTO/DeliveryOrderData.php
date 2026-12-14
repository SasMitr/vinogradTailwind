<?php

namespace App\Models\DTO;

use App\Models\Shop\DeliveryMethod;
use App\Models\Shop\Order\Delivery;
use App\Models\Shop\Order\Order;
use Illuminate\Http\Request;

readonly class DeliveryOrderData
{
    public function __construct(
        public int $methodId,
        public string $methodName,
        public ?string $postalCode,
        public ?string $address,
        public float $cost,
        public float $weight,
    ) {}

//  Сборка DTO из входящего Request перед сохранением в БД
    public static function fromRequest(Request $request, Order $order): self
    {
        $methodId = $request->integer('delivery.method_id');
        $method = DeliveryMethod::query()->where('id', $methodId)->first();

        // Получаем текущую запись доставки из БД (если она уже есть у заказа)
        $existingDelivery = $order->getRelationValue('delivery') ?? $order->delivery()->first();

        // Если поле пришло в запросе ($request->has) — берем новое значение,
        // иначе оставляем старое из БД (чтобы оно не затерлось в null)
        $postalCode = $request->has('delivery.postal_code')
            ? $request->input('delivery.postal_code')
            : $existingDelivery?->postal_code;

        $address = $request->has('delivery.address')
            ? $request->input('delivery.address')
            : $existingDelivery?->address;

        return new self(
            methodId:   $method->id,
            methodName: $method->name,
            postalCode: $postalCode,
            address:    $address,
            cost:       $method->getDeliveryCost($order->getWeight()),
            weight:     $order->getWeight(),
        );
    }

//  Сборка DTO из уже сохраненного заказа (для чтения/вывода)
    public static function fromOrder(Order $order): ?self
    {
        $delivery = $order->getRelationValue('delivery') ?? $order->delivery()->first();

        if (!$delivery instanceof Delivery) {
            return null;
        }

        $method = DeliveryMethod::query()->where('id', $delivery->method_id)->first();

        return new self(
            methodId:   $delivery->method_id,
            methodName: $delivery->method_name,
            postalCode: $delivery->postal_code,
            address:    $delivery->address,
            cost:       $method->getDeliveryCost($order->getWeight()),
            weight:     $order->getWeight(),
        );
    }

    public static function default(): self
    {
        return new self(
            methodId:   1,
            methodName: 'Самовывоз',
            postalCode: null,
            address:    null,
            cost:       0,
            weight:     0,
        );
    }


//  Преобразование в массив для updateOrCreate() в таблице delivery
    public function toArray(): array
    {
        return [
            'method_id'   => $this->methodId,
            'method_name' => $this->methodName,
            'postal_code' => $this->postalCode,
            'address'     => $this->address,
            'cost'        => $this->cost,
            'weight'      => $this->weight,
        ];
    }
}
