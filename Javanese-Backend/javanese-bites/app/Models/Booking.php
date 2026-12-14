<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'user_name',
        'address',
        'phone',
        'menu_or_package',
        'booking_date',
        'quantity',
        'gross_amount',
        'payment_method',
        'payment_status',
        'snap_token',
        'paid_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}