<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'reference',
        'user_id',
        'status',
        'payment_status',
        'pickup_date',
        'return_date',
        'rental_days',
        'subtotal',
        'total_amount',
        'dp_amount',
        'paid_amount',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'pickup_notes',
        'admin_notes',
        'picked_up_at',
        'returned_at',
        'cancelled_at',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
        'rental_days' => 'integer',
        'subtotal' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'picked_up_at' => 'datetime',
        'returned_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function returnRecords(): HasMany
    {
        return $this->hasMany(ReturnRecord::class);
    }

    public function remainingBalance(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }
}
