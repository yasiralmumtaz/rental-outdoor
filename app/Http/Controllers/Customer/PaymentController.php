<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    private const METHODS = [
        'bank_bca' => ['label' => 'Transfer Bank BCA', 'account' => '1234567890', 'holder' => 'PT Highland Gear Nusantara'],
        'bank_mandiri' => ['label' => 'Transfer Bank Mandiri', 'account' => '0987654321', 'holder' => 'PT Highland Gear Nusantara'],
        'ewallet_gopay' => ['label' => 'Dompet GoPay', 'account' => '081200000000', 'holder' => 'Rental Outdoor'],
    ];

    public function show(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeBooking($request, $booking);

        if (in_array($booking->status, ['Confirmed', 'Ready for Pickup', 'Currently Rented', 'Completed'], true)) {
            return redirect()->route('booking.success', $booking);
        }

        return view('customer.payment', [
            'booking' => $booking,
            'methods' => self::METHODS,
            'payment' => $booking->payments()->latest()->first(),
            'dpAmount' => $booking->dp_amount,
            'remaining' => max(0, $booking->total_amount - $booking->paid_amount),
        ]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeBooking($request, $booking);

        $validated = $request->validate([
            'payment_type' => ['required', 'in:dp,full'],
            'method' => ['required', 'in:' . implode(',', array_keys(self::METHODS))],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $amount = $validated['payment_type'] === 'dp'
            ? $booking->dp_amount
            : $booking->total_amount;

        $path = $request->file('proof')->store('payment-proofs', 'public');

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'amount' => $amount,
            'payment_type' => $validated['payment_type'],
            'method' => $validated['method'],
            'proof_path' => $path,
            'status' => 'Pending Verification',
            'paid_at' => now(),
        ]);

        $booking->update([
            'status' => 'Payment Verification',
            'payment_status' => 'Pending Verification',
        ]);

        session()->flash('toast', [
            'message' => 'Bukti pembayaran dikirim. Menunggu verifikasi.',
            'type' => 'success',
        ]);

        return redirect()->route('booking.success', $booking);
    }

    private function authorizeBooking(Request $request, Booking $booking): void
    {
        abort_unless(
            $booking->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );
    }
}
