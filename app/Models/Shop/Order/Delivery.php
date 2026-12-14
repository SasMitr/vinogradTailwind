<?php

namespace App\Models\Shop\Order;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $table = 'vinograd_order_delivery';
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'postal_code',
        'address',
        'method_id',
        'method_name',
        'weight',
        'cost',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

