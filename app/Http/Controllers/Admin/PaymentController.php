<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['booking', 'user'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->whereHas('booking', fn ($q) => $q->where('reference', 'like', "%{$search}%"));
        }

        return view('admin.payments.index', [
            'title' => 'Pembayaran',
            'payments' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'search' => $search,
            'pendingCount' => Payment::where('status', 'Pending Verification')->count(),
        ]);
    }

    public function show(Payment $payment): View
    {
        return view('admin.payments.show', [
            'title' => 'Pembayaran #' . $payment->id,
            'payment' => $payment->load(['booking.items', 'user']),
        ]);
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($payment->status !== 'Pending Verification') {
            return back()->withErrors(['payment' => 'Pembayaran ini sudah diproses.']);
        }

        $booking = $payment->booking;

        if ($validated['action'] === 'reject') {
            $payment->update([
                'status' => 'Rejected',
                'verified_at' => now(),
                'reject_reason' => $validated['reason'] ?? null,
            ]);

            $booking->update(['payment_status' => 'Rejected']);

            session()->flash('toast', ['message' => 'Pembayaran ditolak', 'type' => 'info']);

            return back();
        }

        $paidTotal = $booking->payments()
            ->whereIn('status', ['Paid', 'Partially Paid'])
            ->sum('amount') + $payment->amount;

        $payment->update([
            'status' => $paidTotal >= $booking->total_amount ? 'Paid' : 'Partially Paid',
            'verified_at' => now(),
        ]);

        $booking->update([
            'paid_amount' => $paidTotal,
            'payment_status' => $paidTotal >= $booking->total_amount ? 'Paid' : 'Partially Paid',
        ]);

        if ($booking->status === 'Payment Verification' || $booking->status === 'Awaiting Payment') {
            $booking->update(['status' => 'Confirmed']);
        }

        session()->flash('toast', ['message' => 'Pembayaran disetujui', 'type' => 'success']);

        return back();
    }
}
