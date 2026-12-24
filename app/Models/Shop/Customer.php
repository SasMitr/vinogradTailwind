<?php

namespace App\Models\Shop;

use App\Models\Shop\Order\Order;
use App\Models\Traits\HasFormattedPhones;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFormattedPhones;

    public $timestamps = false;
    protected $fillable = [
        'name',
        'postal_code',
        'address',
        'phone'
    ];

    protected $casts = [
        'phone' => 'array',
    ];
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
