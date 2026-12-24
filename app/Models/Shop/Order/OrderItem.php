<?php

namespace App\Models\Shop\Order;

use App\Casts\PriceCast;
use App\Models\Shop\Modification;
use App\Models\Shop\ModificationProduct;
use App\Models\Shop\Product;
use App\Models\Shop\QueryBuilder\OrderItemQueryBuilder;
use App\Services\OrderService;
use App\Support\ValueObjects\Price;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OrderItem extends Model
{
    protected $table = 'vinograd_order_items';
    public $timestamps = false;
    protected $fillable = ['order_id', 'product_id', 'modification_id', 'price', 'quantity', 'availability'];

    protected $casts = [
        'price' => PriceCast::class
    ];

    public function newEloquentBuilder($query): OrderItemQueryBuilder
    {
        return new OrderItemQueryBuilder($query);
    }

//----Relations------------
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function modification()
    {
        return $this->belongsTo(ModificationProduct::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
//-----------------



    public static function create($order_id, ModificationProduct $modification, $price, $quantity)
    {
        $item = new static;
        $item->order_id = $order_id;
        $item->product_id = $modification->product->id;
        $item->modification_id = $modification->id;
        $item->price = $price;
        $item->quantity = $quantity;
        return $item;
    }

    public function getCost(): Price
    {
        return Price::make(
            $this->price->raw() * $this->quantity,
            $this->order->currency
        );
//        return $this->price->raw() * $this->quantity;
    }

    public static function remove($id)
    {
        OrderItem::where('order_id', $id)->delete();
    }

    public static function getOrderSortedByItems ($order)
    {
        $items = self::getOrderItems1($order);
//        $items = self::getOrderItems($order);

        if (!in_array($order->current_status, [1, 8])) {
            return $items;
        }

        $in_stock_items = OrderService::getInStockItemsCount($order->created_at);
//        dd($in_stock_items, $order->created_at, strtotime($order->created_at));
        return $items->map(function ($item) use ($in_stock_items) {
            $item->availability = (
                $in_stock_items->
                where('product_id', $item->product_id)->
                where('modification_id', $item->modification_id)->
                first()
            )->availability;
            return $item;
        });
    }

    public static function getQuantityByModifications($items)
    {
        return $items->groupBy('modification_name')->map(function ($item, $key) {
            return $item->sum('quantity');
        });
    }

//    public static function getOrderItems (Order $order)
//    {
//        return self::query()->
//        leftJoin('vinograd_products as prod', function ($join) {
//            $join->on('prod.id', '=', 'vinograd_order_items.product_id');
//        })->
//        rightJoin('vinograd_product_modifications as prod_mod', function ($join) {
//            $join->on('prod_mod.id', '=', 'vinograd_order_items.modification_id');
//        })->
//        rightJoin('vinograd_modifications as mod', function ($join) {
//            $join->on('mod.id', '=', 'prod_mod.modification_id');
//        })->
//        select(
//            'vinograd_order_items.id',
//            'vinograd_order_items.order_id',
//            'prod.name as product_name',
//            'prod.id as product_id',
//            'mod.name as modification_name',
//            'mod.id as modification_id',
//            'vinograd_order_items.price as price',
//            'vinograd_order_items.quantity as quantity'
//        )->
//        selectRaw('1 as `availability`')->
//        where('order_id', $order->id)->
//        orderBy('product_name')->
////        with('order:id,currency')->
//        get()->
//        each(fn ($item) => $item->setRelation('order', $order));
//    }

    public static function getOrderItems1(Order $order): Collection
    {
        // Кэшируем справочник модификаций: [1 => 'Черенки', 3 => 'Саженцы']
        $modifications = Modification::getModificationsFromCache();

        $items = self::query()
            ->leftJoin('vinograd_products as prod', 'prod.id', '=', 'vinograd_order_items.product_id')
            ->leftJoin('vinograd_product_modifications as prod_mod', 'prod_mod.id', '=', 'vinograd_order_items.modification_id')
            ->where('vinograd_order_items.order_id', $order->id)
            ->select([
                'vinograd_order_items.id',
                'vinograd_order_items.order_id',
                'vinograd_order_items.product_id',
                'prod.name as product_name',
                'prod_mod.modification_id',
                'vinograd_order_items.price',
                'vinograd_order_items.quantity',
                DB::raw('1 as availability'),
            ])
            ->orderBy('prod.name')
            ->get()
            ->each(function (self $item) use ($order, $modifications) {
                $item->setAttribute('modification_name', $modifications[$item->modification_id] ?? null);
                $item->setRelation('order', $order);
            });

        // Привязываем коллекцию к самому заказу, чтобы $order->items не делал повторный SQL-запрос
//        $order->setRelation('items', $items);

        return $items;
    }
}
