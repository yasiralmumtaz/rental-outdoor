<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CartSession;
use App\Services\AvailabilityService;
use App\Services\BookingCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly BookingCalculationService $calculation,
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cart = CartSession::current();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('customer.checkout', [
            'cart' => $cart,
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
            'days' => $cart->rentalDays(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = CartSession::current();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:1000'],
            'pickup_notes' => ['nullable', 'string', 'max:1000'],
            'agree_terms' => ['accepted'],
        ]);

        foreach ($cart->lines() as $line) {
            if (! $this->availability->assertAvailable(
                $line['product'],
                $cart->pickup_date,
                $cart->return_date,
                $line['quantity']
            )) {
                return back()
                    ->withErrors(['cart' => "Stok {$line['product']->name} tidak mencukupi pada tanggal yang dipilih."])
                    ->withInput();
            }
        }

        $booking = DB::transaction(function () use ($cart, $validated, $request) {
            $booking = Booking::create([
                'reference' => $this->generateReference(),
                'user_id' => $request->user()->id,
                'status' => 'Awaiting Payment',
                'payment_status' => 'Unpaid',
                'pickup_date' => $cart->pickup_date,
                'return_date' => $cart->return_date,
                'pickup_notes' => $validated['pickup_notes'] ?? null,
                'customer_name' => $validated['full_name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'customer_address' => $validated['address'],
                'rental_days' => $cart->rentalDays(),
                'subtotal' => $cart->subtotal(),
                'total_amount' => $cart->subtotal(),
                'dp_amount' => $this->calculation->dpAmount($cart->subtotal()),
            ]);

            foreach ($cart->lines() as $line) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'],
                    'daily_price' => $line['product']->daily_price,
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

        CartSession::current()->clear();

        return redirect()->route('payment.show', $booking);
    }

    private function generateReference(): string
    {
        do {
            $reference = 'RNT-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        } while (Booking::where('reference', $reference)->exists());

        return $reference;
    }
}
