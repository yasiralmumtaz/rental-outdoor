<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    private const TRANSITIONS = [
        'Pending Confirmation' => ['Confirmed', 'Cancelled'],
        'Awaiting Payment' => ['Payment Verification', 'Cancelled'],
        'Payment Verification' => ['Confirmed', 'Cancelled'],
        'Confirmed' => ['Ready for Pickup', 'Cancelled'],
        'Ready for Pickup' => ['Currently Rented'],
        'Currently Rented' => ['Returned'],
        'Returned' => ['Completed'],
    ];

    public function index(Request $request): View
    {
        $query = Booking::with('user')->latest();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->query('from')) {
            $query->whereDate('pickup_date', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('pickup_date', '<=', $to);
        }

        return view('admin.bookings.index', [
            'title' => 'Pemesanan',
            'bookings' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'status' => $status,
            'from' => $from,
            'to' => $to,
            'statuses' => array_keys(self::TRANSITIONS) ,
        ]);
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', [
            'title' => 'Pemesanan ' . $booking->reference,
            'booking' => $booking->load(['user', 'items', 'payments', 'returnRecords']),
            'nextStatuses' => self::TRANSITIONS[$booking->status] ?? [],
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
        ]);

        $allowed = self::TRANSITIONS[$booking->status] ?? [];
        if (! in_array($validated['status'], $allowed, true)) {
            return back()->withErrors(['status' => 'Transisi status tidak valid.']);
        }

        $booking->update(['status' => $validated['status']]);

        if ($validated['status'] === 'Cancelled') {
            $booking->update(['cancelled_at' => now()]);
        }
        if ($validated['status'] === 'Currently Rented') {
            $booking->update(['picked_up_at' => now()]);
        }
        if ($validated['status'] === 'Returned') {
            $booking->update(['returned_at' => now()]);
        }

        session()->flash('toast', ['message' => 'Status pemesanan diperbarui menjadi ' . $validated['status'], 'type' => 'success']);

        return back();
    }

    public function updateNotes(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update(['admin_notes' => $validated['admin_notes']]);

        session()->flash('toast', ['message' => 'Catatan disimpan', 'type' => 'success']);

        return back();
    }
}
