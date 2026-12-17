<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'specs',
        'daily_price',
        'total_stock',
        'maintenance_stock',
        'damaged_stock',
        'condition_status',
        'rental_count',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'specs' => 'array',
        'daily_price' => 'decimal:2',
        'total_stock' => 'integer',
        'maintenance_stock' => 'integer',
        'damaged_stock' => 'integer',
        'rental_count' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_items')
            ->withPivot(['quantity', 'daily_price', 'subtotal', 'product_name'])
            ->withTimestamps();
    }

    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function primaryImage(): ?string
    {
        return $this->images->first()?->path;
    }
}
