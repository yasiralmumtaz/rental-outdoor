<?php

namespace App\Services;

use App\Models\Product;

class InventoryService
{
    public function reservedStock(Product $product): int
    {
        return (int) $product->bookings()
            ->whereIn('status', [
                'Pending Confirmation',
                'Awaiting Payment',
                'Payment Verification',
                'Confirmed',
                'Ready for Pickup',
                'Currently Rented',
            ])
            ->withSum('items as reserved_sum', 'quantity')
            ->get()
            ->sum(fn ($booking) => (int) ($booking->reserved_sum ?? 0));
    }

    public function rentedStock(Product $product): int
    {
        return (int) $product->bookings()
            ->where('status', 'Currently Rented')
            ->withSum('items as rented_sum', 'quantity')
            ->get()
            ->sum(fn ($booking) => (int) ($booking->rented_sum ?? 0));
    }

    public function availableStock(Product $product): int
    {
        return max(
            0,
            (int) $product->total_stock
                - (int) $product->maintenance_stock
                - (int) $product->damaged_stock
                - $this->reservedStock($product)
        );
    }
}
