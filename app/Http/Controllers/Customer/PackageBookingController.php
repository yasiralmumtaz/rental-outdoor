<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Package;
use App\Services\AvailabilityService;
use App\Services\BookingCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PackageBookingController extends Controller
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly BookingCalculationService $calculation,
    ) {
    }

    public function create(Request $request, Package $package): View
    {
        abort_unless($package->is_active, 404);

        $package->load(['items.product.category']);

        $pickupDate = $request->query('pickup_date');
        $returnDate = $request->query('return_date');

        $availability = null;
        if ($pickupDate && $returnDate && Validator::make([
            'pickup_date' => $pickupDate,
            'return_date' => $returnDate,
        ], [
            'pickup_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
        ])->passes()) {
            $availability = $this->checkPackageAvailability($package, $pickupDate, $returnDate);
        }

        return view('customer.package-checkout', [
            'package' => $package,
            'pickupDate' => old('pickup_date', $pickupDate ?: now()->toDateString()),
            'returnDate' => old('return_date', $returnDate ?: now()->addDay()->toDateString()),
            'availability' => $availability,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request, Package $package): RedirectResponse
    {
        abort_unless($package->is_active, 404);

        $package->load(['items.product.category']);

        if ($package->items->isEmpty()) {
            return back()->withInput()->withErrors([
                'package' => 'Paket ini belum memiliki item yang dapat disewa.',
            ]);
        }

        $validated = $request->validate([
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:1000'],
            'pickup_notes' => ['nullable', 'string', 'max:1000'],
            'agree_terms' => ['accepted'],
        ]);

        $availability = $this->checkPackageAvailability(
            $package,
            $validated['pickup_date'],
            $validated['return_date']
        );

        if (! $availability['available']) {
            return back()->withInput()->withErrors(['package' => $availability['message']]);
        }

        $days = $this->calculation->rentalDays($validated['pickup_date'], $validated['return_date']);
        $subtotal = (int) round((float) $package->daily_price * $days);
        $lines = $this->packageLines($package, $days);

        $booking = DB::transaction(function () use ($validated, $request, $days, $subtotal, $lines) {
            $booking = Booking::create([
                'reference' => $this->generateReference(),
                'user_id' => $request->user()->id,
                'status' => 'Awaiting Payment',
                'payment_status' => 'Unpaid',
                'pickup_date' => $validated['pickup_date'],
                'return_date' => $validated['return_date'],
                'pickup_notes' => $validated['pickup_notes'] ?? null,
                'customer_name' => $validated['full_name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'customer_address' => $validated['address'],
                'rental_days' => $days,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
                'dp_amount' => $this->calculation->dpAmount($subtotal),
            ]);

            foreach ($lines as $line) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'],
                    'daily_price' => $line['daily_price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->increment('rental_count', $line['quantity']);
            }

            $request->user()->update([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);

            return $booking;
        });

        return redirect()->route('payment.show', $booking);
    }

    /**
     * @return array{available: bool, message: string|null}
     */
    private function checkPackageAvailability(Package $package, string $pickupDate, string $returnDate): array
    {
        foreach ($package->items as $item) {
            $product = $item->product;
            $quantity = max(1, (int) $item->quantity);

            if (! $product || ! $product->is_active) {
                $name = $product?->name ?? 'Item paket';

                return [
                    'available' => false,
                    'message' => "{$name} sedang tidak tersedia untuk paket ini.",
                ];
            }

            if (! $this->availability->assertAvailable($product, $pickupDate, $returnDate, $quantity)) {
                return [
                    'available' => false,
                    'message' => "Stok {$product->name} tidak mencukupi untuk paket pada tanggal yang dipilih (butuh {$quantity} unit).",
                ];
            }
        }

        return ['available' => true, 'message' => null];
    }

    /**
     * Expand package items into product booking lines priced at the package rate.
     *
     * @return array<int, array{product: \App\Models\Product, quantity: int, daily_price: float, subtotal: float}>
     */
    private function packageLines(Package $package, int $days): array
    {
        $items = $package->items
            ->filter(fn ($item) => $item->product !== null)
            ->values();

        $weights = $items->map(
            fn ($item) => (float) $item->product->daily_price * max(1, (int) $item->quantity)
        );
        $totalWeight = max(0.01, (float) $weights->sum());
        $packageDaily = (float) $package->daily_price;

        $remainingDaily = $packageDaily;
        $lines = [];

        foreach ($items as $index => $item) {
            $quantity = max(1, (int) $item->quantity);
            $isLast = $index === $items->count() - 1;
            $lineDaily = $isLast
                ? $remainingDaily
                : round($packageDaily * ((float) $weights[$index] / $totalWeight), 2);
            $remainingDaily = round($remainingDaily - $lineDaily, 2);

            $lines[] = [
                'product' => $item->product,
                'quantity' => $quantity,
                'daily_price' => round($lineDaily / $quantity, 2),
                'subtotal' => round($lineDaily * $days, 2),
            ];
        }

        return $lines;
    }

    private function generateReference(): string
    {
        do {
            $reference = 'RNT-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        } while (Booking::where('reference', $reference)->exists());

        return $reference;
    }
}
