<?php

namespace App\Models\Shop;

use App\Models\Traits\HasFormattedPhones;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFormattedPhones;

    public $timestamps = false;
    protected $fillable = [
        'postal_code',
        'address',
        'phone'
    ];

    protected $casts = [
        'phone' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
