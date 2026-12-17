<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRecord extends Model
{
    protected $fillable = [
        'booking_id',
        'inspector_id',
        'returned_at',
        'late_charge',
        'damage_charge',
        'notes',
        'items',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
        'late_charge' => 'decimal:2',
        'damage_charge' => 'decimal:2',
        'items' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
