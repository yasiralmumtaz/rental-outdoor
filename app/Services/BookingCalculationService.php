<?php

namespace App\Services;

use App\Models\Product;
use Carbon\CarbonImmutable;

class BookingCalculationService
{
    public function rentalDays(string $pickupDate, string $returnDate): int
    {
        $pickup = CarbonImmutable::parse($pickupDate)->startOfDay();
        $return = CarbonImmutable::parse($returnDate)->startOfDay();

        if (! $return->gt($pickup)) {
            throw new \InvalidArgumentException('Tanggal pengembalian harus setelah tanggal pengambilan.');
        }

        return max(1, $pickup->diffInDays($return));
    }

    public function itemSubtotal(Product $product, string $pickupDate, string $returnDate, int $quantity): int
    {
        $days = $this->rentalDays($pickupDate, $returnDate);

        return (int) round($product->daily_price * $days * $quantity);
    }

    public function cartTotal(iterable $lines, string $pickupDate, string $returnDate): int
    {
        $total = 0;
        foreach ($lines as $line) {
            $total += $this->itemSubtotal($line['product'], $pickupDate, $returnDate, $line['quantity']);
        }

        return $total;
    }

    public function dpAmount(int $total, float $ratio = 0.5): int
    {
        return (int) ceil($total * $ratio);
    }
}
