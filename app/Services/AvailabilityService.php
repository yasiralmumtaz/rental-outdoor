<?php

namespace App\Services;

use App\Models\Product;
use Carbon\CarbonImmutable;

class AvailabilityService
{
    private const ACTIVE_STATUSES = [
        'Pending Confirmation',
        'Awaiting Payment',
        'Payment Verification',
        'Confirmed',
        'Ready for Pickup',
        'Currently Rented',
    ];

    public function availableQty(Product $product, string $pickupDate, string $returnDate): int
    {
        $pickup = CarbonImmutable::parse($pickupDate)->startOfDay();
        $return = CarbonImmutable::parse($returnDate)->startOfDay();

        if (! $return->gt($pickup)) {
            return 0;
        }

        $unusable = (int) $product->maintenance_stock + (int) $product->damaged_stock;
        $base = (int) $product->total_stock - $unusable;

        if ($base <= 0) {
            return 0;
        }

        $overlapping = $product->bookings()
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->whereDate('pickup_date', '<', $return->toDateString())
            ->whereDate('return_date', '>', $pickup->toDateString())
            ->withSum('items as reserved_sum', 'quantity')
            ->get()
            ->sum(fn ($booking) => (int) ($booking->reserved_sum ?? 0));

        return max(0, $base - $overlapping);
    }

    public function assertAvailable(Product $product, string $pickupDate, string $returnDate, int $quantity): bool
    {
        return $quantity <= $this->availableQty($product, $pickupDate, $returnDate);
    }
}
