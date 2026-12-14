<?php

namespace App\Services;

//use App\cart\Cart;
//use App\Mail\Admin\OrderAddMail;
use App\Models\DTO\CustomerData;
use App\Models\Shop\Modification;
use App\Models\Shop\Order\DeliveryData;
use App\Models\Shop\Order\Order;
use App\Models\Shop\Order\OrderItem;
use App\Status\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

//use App\Notifications\OrderCustomerMail;
//use App\Notifications\OrderReplyCustomerMail;
//use App\Notifications\SendCodeMail;
//use App\Repositories\CorrespondenceRepository;
//use App\Repositories\ItemRepository;
//use App\Repositories\ModificationRepository;
//use App\Repositories\OrderRepository;

class OrderService
{
    private $cart;
    private $orders;
    private $statusService;
    private $items;
    private $modifications;
    private $correspondence;

    public function __construct(
//        Cart $cart,
//        OrderRepository $orders,
//        StatusService $statusService,
//        ItemRepository $items,
//        ModificationRepository $modifications,
//        CorrespondenceRepository $correspondence
    )
    {
//        $this->cart = $cart;
//        $this->orders = $orders;
//        $this->statusService = $statusService;
//        $this->items = $items;
//        $this->modifications = $modifications;
//        $this->correspondence = $correspondence;
    }

//    public function createNewOrder(Request $request, $status): Order
//    {
//
////        dd($request->all());
//
//        $order = Order::create(
//            Auth::check() ? Auth::id() : UserService::resolve($request->customer),
//            new DeliveryData(),
//            CustomerData::fromRequest($request),
//            0,
//            null,
//            $status
//        );
//        $order->save();
//        return $order;
//    }

    public function remove ($id)
    {
        $order = $this->orders->get($id);
//        return DB::transaction(function() use ($order)
//        {

//        Удалить все комментарии поста
//        $post->comments()->delete();

            $this->statusService->remove($order);
            foreach ($order->items as $item) {
                $this->items->remove($item);
            }
            foreach ($order->correspondences as $correspondence) {
                $this->correspondence->remove($correspondence);
            }
            $this->orders->remove($order);
//        });
    }

    public function mergeOrders($order_id, $merge_order_id)
    {
        $order = $this->orders->get($order_id);
        $merge_orders = $this->orders->get($merge_order_id);
        foreach ($merge_orders->items as $item){
            $res = null;
            foreach ($order->items as $order_item){
                if ($item->product_id == $order_item->product_id AND $item->modification_id == $order_item->modification_id){
                    $order_item->quantity += $item->quantity;
                    $res = $order_item;
                    break;
                } else {
                    $item->order_id = $order_id;
                    $res = $item;
                }
            }
            $this->items->save($res);
        }
        $this->remove($merge_order_id);
        $order = $this->orders->get($order_id);
        (new OrderItemService)->newOrderCost($order, 0);
    }

    public function checkout($request): Order
    {
        return DB::transaction(function() use ($request)
        {
            $user_id = (Auth::check()) ? Auth::id() : null;
            $order = Order::create(
//                $user_id,
                $this->newDeliveryData($request), // new DeliveryData()
                null,
//                CustomerData::fromRequest($request),
                $this->cart->getCost()->getTotal(),
                $request->note,
                Status::NEW
            );
            $this->orders->save($order);

            foreach ($this->cart->getItems() as $item)
            {
                $modification = Modification::find($item->getModificationId());
                $modification->checkout($item->getQuantity(), false);
                $this->modifications->save($modification);

                $orderItem = OrderItem::create(
                    $order->id,
                    $modification,
                    $item->getPrice(),
                    $item->getQuantity()
                );
                $this->items->save($orderItem);
            }

            $this->cart->clear();
            return $order;
        });
    }

    public function adminNoteEdit(Request $request)
    {
        return DB::transaction(function() use ($request)
        {
            $order = $this->orders->get($request->order_id);
            $order->admin_note = $request->admin_note;
            $this->orders->save($order);
        });
    }

    public static function getOtherOrders($order)
    {
        $orders = Order::query()->with('user.profile', 'customer');
        $order->user_id
            ? $orders->where('user_id', $order->user_id)
            : $orders->where('customer_id', $order->customer_id);
        return $orders->orderBy('id', 'desc')->get();


//        $query = Order::where('id', '<>', $order->id);
//        $query->where(function ($query) use ($order) {
//            if ($order->customer['email']) {
//                $query->where('customer', 'like', '%' . $order->customer['email'] . '%');
//            }
//            if ($order->customer['phone']) {
//                $query->orWhere('customer', 'like', '%' . preg_replace("/[^\d]/", '', $order->customer['phone']) . '%');
//            }
//        });
//        $orders = $query->orderBy('id', 'desc')->get();
//        return $orders->isNotEmpty() ? $orders : false;
    }

    public static function getOtherOrders1($order)
    {
        $query = Order::where('id', '<>', $order->id);
        $query->where(function ($query) use ($order) {
            if ($order->contact->email) {
                $query->where('customerr', 'like', '%' . $order->contact->email . '%');
            }
            if ($order->contact->phone) {
                $query->orWhere('customerr', 'like', '%' . preg_replace("/[^\d]/", '', $order->contact->phone[0]) . '%');
            }
        });
        $orders = $query->orderBy('id', 'desc')->get();
        return $orders->isNotEmpty() ? $orders : false;
    }

    public static function getArrayStasusesList($orders)
    {
        $statuses = [];
        foreach ($orders as $order)
        {
            $statuses[$order->id] = $order->statuses->allowedTransitions;
        }
        return$statuses;
    }

    public function setTrackCode($order_id, $track_code)
    {
        return DB::transaction(function () use ($order_id, $track_code)
        {
            $order = $this->orders->get($order_id);
            $order->setTrackCode($track_code);
            $this->orders->save($order);
        });
    }

    public function setPrintCount($order_id)
    {
        return DB::transaction(function () use ($order_id)
        {
            $order = $this->orders->get($order_id);
            $order->setPrintCount();
            $this->orders->save($order);
            return $order->print_count;
        });
    }

    public static function getInStockItemsCount($date)
    {
        return self::RawJoin()->
            select(
                'prod.id as product_id',
                'mod.id as modification_id'
            )->
            selectRaw('`prod_mod`.`in_stock` - SUM(`items`.`quantity`) as `availability`')->
            where('created_at', '<=', $date)->
            whereIn('current_status', [1, 8])->
            groupBy('product_id', 'modification_id', 'prod_mod.in_stock')->
            get();
    }

    public static function RawJoin ()
    {
        return Order::
            leftJoin('vinograd_order_items as items', function ($join) {
                $join->on('vinograd_orders.id', '=', 'items.order_id');
            })->
            rightJoin('vinograd_products as prod', function ($join) {
                $join->on('prod.id', '=', 'items.product_id');
            })->
            rightJoin('vinograd_product_modifications as prod_mod', function ($join) {
                $join->on('prod_mod.id', '=', 'items.modification_id');
            })->
            rightJoin('vinograd_modifications as mod', function ($join) {
                $join->on('mod.id', '=', 'prod_mod.modification_id');
            });
    }
}
