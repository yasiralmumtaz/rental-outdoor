<?php

namespace App\Models;

use App\Services\AvailabilityService;
use App\Services\BookingCalculationService;
use Illuminate\Support\Facades\Session;

class CartSession
{
    public const KEY = 'rental_cart';

    public ?string $pickup_date = null;

    public ?string $return_date = null;

    /** @var array<int, array{product_id: int, quantity: int}> */
    public array $items = [];

    public static function current(): self
    {
        $data = Session::get(self::KEY, [
            'pickup_date' => null,
            'return_date' => null,
            'items' => [],
        ]);

        $cart = new self;
        $cart->pickup_date = $data['pickup_date'] ?? null;
        $cart->return_date = $data['return_date'] ?? null;
        $cart->items = array_values($data['items'] ?? []);
        $cart->syncCount();

        return $cart;
    }

    public static function persist(self $cart): void
    {
        Session::put(self::KEY, [
            'pickup_date' => $cart->pickup_date,
            'return_date' => $cart->return_date,
            'items' => $cart->items,
        ]);
        $cart->syncCount();
    }

    public function add(int $productId, int $quantity, string $pickupDate, string $returnDate): void
    {
        $product = Product::where('id', $productId)->where('is_active', true)->firstOrFail();

        if (($this->pickup_date && $this->pickup_date !== $pickupDate)
            || ($this->return_date && $this->return_date !== $returnDate)) {
            $this->items = [];
        }

        $this->pickup_date = $pickupDate;
        $this->return_date = $returnDate;

        $existingQty = 0;
        foreach ($this->items as $item) {
            if ((int) $item['product_id'] === $productId) {
                $existingQty = (int) $item['quantity'];
            }
        }

        $requested = $existingQty + $quantity;
        $available = app(AvailabilityService::class)->availableQty($product, $pickupDate, $returnDate);

        if ($requested > $available) {
            throw new \RuntimeException("Hanya {$available} unit tersedia pada tanggal yang dipilih.");
        }

        $found = false;
        foreach ($this->items as &$item) {
            if ((int) $item['product_id'] === $productId) {
                $item['quantity'] = $requested;
                $found = true;
            }
        }
        unset($item);

        if (! $found) {
            $this->items[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ];
        }

        self::persist($this);
    }

    public function updateQuantity(string $lineId, int $quantity): void
    {
        $index = $this->indexOf($lineId);
        if ($index === null) {
            return;
        }

        $product = Product::find($this->items[$index]['product_id']);
        if ($product && $this->pickup_date && $this->return_date) {
            $available = app(AvailabilityService::class)->availableQty($product, $this->pickup_date, $this->return_date);
            if ($quantity > $available) {
                throw new \RuntimeException("Hanya {$available} unit tersedia pada tanggal yang dipilih.");
            }
        }

        if ($quantity <= 0) {
            unset($this->items[$index]);
        } else {
            $this->items[$index]['quantity'] = $quantity;
        }

        $this->items = array_values($this->items);
        self::persist($this);
    }

    public function remove(string $lineId): void
    {
        $index = $this->indexOf($lineId);
        if ($index !== null) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
            self::persist($this);
        }
    }

    public function clear(): void
    {
        $this->items = [];
        $this->pickup_date = null;
        $this->return_date = null;
        self::persist($this);
    }

    public function lines(): array
    {
        $lines = [];
        $calculation = app(BookingCalculationService::class);

        foreach ($this->items as $item) {
            $product = Product::with('category')->find($item['product_id']);
            if (! $product) {
                continue;
            }

            $quantity = (int) $item['quantity'];
            $subtotal = 0;
            if ($this->pickup_date && $this->return_date) {
                $subtotal = $calculation->itemSubtotal($product, $this->pickup_date, $this->return_date, $quantity);
            }

            $lines[] = [
                'id' => $this->lineId($item['product_id']),
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return $lines;
    }

    public function subtotal(): int
    {
        $total = 0;
        foreach ($this->lines() as $line) {
            $total += $line['subtotal'];
        }

        return $total;
    }

    public function rentalDays(): int
    {
        if (! $this->pickup_date || ! $this->return_date) {
            return 0;
        }

        try {
            return app(BookingCalculationService::class)->rentalDays($this->pickup_date, $this->return_date);
        } catch (\InvalidArgumentException) {
            return 0;
        }
    }

    public function isEmpty(): bool
    {
        return count($this->items) === 0;
    }

    private function indexOf(string $lineId): ?int
    {
        foreach ($this->items as $index => $item) {
            if ($this->lineId((int) $item['product_id']) === $lineId) {
                return $index;
            }
        }

        return null;
    }

    private function lineId(int $productId): string
    {
        return 'p' . $productId;
    }

    private function syncCount(): void
    {
        $count = 0;
        foreach ($this->items as $item) {
            $count += (int) ($item['quantity'] ?? 0);
        }
        Session::put('cart_count', $count);
    }
}
