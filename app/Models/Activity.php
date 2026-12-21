<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Activity extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Activity $activity) {
            if (! $activity->slug) {
                $activity->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $activity->name), '-'));
            }
        });
    }
}
