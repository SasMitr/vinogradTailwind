<?php

namespace App\Models\Shop\Order;

use App\Casts\PriceCast;
use App\Models\DTO\CustomerData;
use App\Models\Shop\Collections\OrderCollection;
use App\Models\Shop\Customer;
use App\Models\Shop\DeliveryMethod;
use App\Models\Shop\Profile;
use App\Models\Shop\QueryBuilder\OrderQueryBuilder;
use App\Models\Shop\User;
use App\Status\Status;
use App\Support\ValueObjects\Price;
use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

/**
 * @method static Order|OrderQueryBuilder $query
 */
#[CollectedBy(OrderCollection::class)]
class Order extends Model
{
    use Notifiable;

    const ORDERED_LIST = [
        Status::NEW,
        Status::PRELIMINARY,
        Status::FORMED
    ];

    const SOLD_LIST = [
        Status::PAID,
        Status::SENT,
        Status::COMPLETED
    ];

    protected $table = 'vinograd_orders';
    public $timestamps = false;
    protected $fillable = [
        'created_at',
        'completed_at',
        'user_id',
        'cost',
        'currency',
        'note',
        'admin_note',
        'current_status',
        'track_code',
        'statuses_json',
        'print_count',
        'date_build'
    ];

    protected $casts = [
        'statuses_json' => 'array',
        'cost' => PriceCast::class
    ];

    public $customerData;

//    public function getStatusesAttribute(): OrderState
//    {
//        return Status::createStatus((int)$this->current_status, $this);
//    }


    ########## Attribute ##########

    public function statuses(): Attribute
    {
        return Attribute::make(
            get: fn() => Status::createStatus((int)$this->current_status, $this)
        );
    }

    protected function completedAt(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value) => getRusDate($value),
        );
    }

    protected function contact(): Attribute
    {
        return Attribute::make(
            get: fn (): ?CustomerData => CustomerData::fromOrder($this)
        );
    }
//----------------------------

    ########## Relationships ################

//    public function user()
//    {
//        return $this->hasMany(User::class);
//    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function correspondences()
    {
        return $this->hasMany(OrderCorrespondence::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }
//  ----------------------------------------------

    public function newEloquentBuilder($query): OrderQueryBuilder
    {
        return new OrderQueryBuilder($query);
    }
// ----------------------------------

//    public static function create($user_id, $deliveryData, $customerData, $cost, $note, $status): self
//    {
//        $order = new static();
//        $order->user_id = $user_id;
//        $order->delivery = $deliveryData;
//        $order->customer = $customerData;
//        $order->cost = $cost;
////        $order->currency = realCurr()->code;
//        $order->note = $note;
//        $order->created_at = time();
//        $order->addStatus($status);
//        return $order;
//    }

    public function edit(CustomerData $customerData, $note): void
    {
        $this->customerData = $customerData;
        $this->note = $note;
    }

    public function get($id): Order
    {
        if (!$order = Order::with('items')->find($id)) {
            throw new \RuntimeException('Order is not found.');
        }
        return $order;
    }

    public function orderSave(): void
    {
        if (!$this->save()) {
            throw new \RuntimeException('Saving error.');
        }
    }

    public function remove(): void
    {
        if (!$this->delete()) {
            throw new \RuntimeException('Removing error.');
        }
    }

//    public function isCompleted(): void
//    {
//        if ($this->isCompleted()) {
//            throw new \RuntimeException('Заказ закрыт.');
//        }
//    }

/////////////////

    public function getWeight(): int
    {
        return $this->items->map(function ($item) {
            return $item->modification->property->weight * $item->quantity;
        })->sum();
    }

    public function getTotalCost(): Price
    {
        return Price::make($this->cost->raw() + $this->delivery->cost, $this->currency);
    }

    public function getDeliveryCost()
    {
        return Price::make(
            $this->delivery->cost,
            $this->currency
        );
    }

//////////

    public function canBePaid(): bool
    {
        return $this->isNew();
    }

    public function isNew(): bool
    {
        return $this->current_status == Status::NEW;
    }

    public function isPaid(): bool
    {
        return $this->current_status == Status::PAID;
    }

    public function isSent(): bool
    {
        return $this->current_status == Status::SENT;
    }

    public function isCompleted(): bool
    {
        return $this->current_status == Status::COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->current_status == Status::CANCELLED;
    }

    public function isCancelledByCustomer(): bool
    {
        return $this->current_status == Status::CANCELLED_BY_CUSTOMER;
    }

    public function isPreliminsry(): bool
    {
        return $this->current_status == Status::PRELIMINARY;
    }

    public function isFormed(): bool
    {
        return $this->current_status == Status::FORMED;
    }

    public function isMailed()
    {
        return ($this->delivery?->method_id == 2 || $this->delivery?->method_id == 5 || $this->delivery?->method_id == 6);
    }

    public function isBoxberrySent ()
    {
        return $this->delivery?->method_id == 7;
    }

    public function isPickup ()
    {
        return $this->delivery?->method_id == 1;
    }

    public function isInCart ($modification)
    {
//        if ($this->items->contains('product_id', $modification->product_id) && $this->items->contains('modification_id', $modification->id)){
//            dd($this->items->where('product_id', $modification->product_id)->where('modification_id', $modification->id)->value('quantity'));
//        }
        return $this->items->contains('product_id', $modification->product_id) && $this->items->contains('modification_id', $modification->id)
            ? $this->items->where('product_id', $modification->product_id)->where('modification_id', $modification->id)->value('quantity')
            : false;
    }

    public function isAllowedDateBuild(): bool
    {
        return !($this->isSent() || $this->isCancelled() || $this->isCancelledByCustomer());
//        if ($this->isSent() || $this->isCancelled() || $this->isCancelledByCustomer()) {
//            return false;
//        }
//        return true;
    }

    public function isTrackCode(): bool
    {
        return $this->track_code !== null;
    }

    public function isDateBuild(): bool
    {
        return $this->date_build !== null;
    }

    public function isCreatedByAdmin(): bool
    {
        return in_array($this->user_id, [2, 3, 4]);
    }

    public function isGistoryFormed (): bool
    {
//        dd(collect($this->statuses_json), Status::FORMED, collect($this->statuses_json)->contains('value', Status::FORMED));
//        return array_search(Status::FORMED, array_column($order->statuses_json, 'value'));
        return collect($this->statuses_json)->contains('value', Status::FORMED);
    }

    ///////////////////////

    public function addStatus($value): void
    {
        if ($value == Status::NEW) {
            $this->statuses_json = [];
        }
        $this->statuses_json = $this->statuses_json ?: [];
        $this->statuses_json = array_merge($this->statuses_json, [
            new Status($value, time())
        ]);
        $this->current_status = $value;

        if ($value == Status::COMPLETED) {
            $this->completed_at = time();
        }
    }

    public function getPercent($totalCost)
    {
        return round(($this->cost * 100) / $totalCost, 1);
    }

    public function routeNotificationForMail(Notification $notification): array|string
    {
        return $this->customer['email'];
    }

    public function setTrackCode($code)
    {
        if ($code) {
            $this->track_code = $code;

            if($this->isBoxberrySent()) {
                $this->admin_note = $this->admin_note . ' ' . $code;
            }
        }
    }

    public function setPrintCount()
    {
        $this->print_count = $this->print_count ? $this->print_count + 1 : 1;
    }

    public function setDateBuild($date_build)
    {
        $this->date_build = $date_build;
    }

    public function getDateBuild()
    {
        return $this->date_build;
    }

    ##########################

    public function scopeTimeRange($query, $dateRange, $status)
    {
        $data = !isset($status) ? 'completed_at' : 'created_at';
//        $data = !$status ? 'completed_at' : 'created_at';
        $query->where($data, '>=', $dateRange['from']);
        if ($dateRange['to']) {
            $query->where($data, '<=', $dateRange['to']);
        }
        return $query;
    }

    public function scopeStatus($query, $status)
    {
        return $status
            ? $query->where('current_status', $status)
            : $query;
    }

    public function scopeWhereStatus($query, $status)
    {
        if (is_array($status)) {
            return $query->whereIn('current_status', $status);
        }
        return $status
            ? $query->where('current_status', $status)
            : $query->where('current_status', Status::COMPLETED);
    }

    public function scopeSelectOrdersByNumbers($query, $order_ids)
    {
        return $order_ids
            ? $query->whereIn('vinograd_orders.id', $order_ids)
            : $query;
    }


}
