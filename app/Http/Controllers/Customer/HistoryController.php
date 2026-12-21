<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    private const CANCELABLE = [
        'Pending Confirmation',
        'Awaiting Payment',
        'Payment Verification',
        'Confirmed',
    ];

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = Booking::where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest();

        if ($statusFilter && $statusFilter !== 'all') {
            $map = [
                'awaiting_payment' => ['Awaiting Payment', 'Payment Verification'],
                'confirmed' => ['Confirmed', 'Ready for Pickup'],
                'rented' => ['Currently Rented'],
                'completed' => ['Completed', 'Returned'],
                'cancelled' => ['Cancelled'],
            ];
            $statuses = $map[$statusFilter] ?? [$statusFilter];
            $query->whereIn('status', $statuses);
        }

        return view('customer.history', [
            'bookings' => $query->paginate(10)->withQueryString(),
            'activeFilter' => $statusFilter ?? 'all',
            'title' => 'Riwayat sewa',
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('customer.booking-detail', [
            'booking' => $booking->load(['items', 'payments', 'returnRecords']),
            'title' => 'Pemesanan ' . $booking->reference,
            'canCancel' => in_array($booking->status, self::CANCELABLE, true),
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! in_array($booking->status, self::CANCELABLE, true)) {
            return back()->withErrors(['booking' => 'Pemesanan ini tidak dapat lagi dibatalkan.']);
        }

        $booking->update([
            'status' => 'Cancelled',
            'cancelled_at' => now(),
        ]);

        session()->flash('toast', ['message' => 'Pemesanan dibatalkan', 'type' => 'info']);

        return redirect()->route('history.index');
    }
}
