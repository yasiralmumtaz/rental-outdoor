<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ReturnRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function index(): View
    {
        $active = Booking::whereIn('status', ['Ready for Pickup', 'Currently Rented'])
            ->with('user')
            ->orderBy('return_date')
            ->get()
            ->groupBy(fn ($b) => $b->return_date < now()->toDateString()
                ? 'overdue'
                : ($b->return_date === now()->toDateString() ? 'due_today' : 'upcoming'));

        return view('admin.returns.index', [
            'title' => 'Pengembalian',
            'overdue' => $active->get('overdue', collect()),
            'dueToday' => $active->get('due_today', collect()),
            'upcoming' => $active->get('upcoming', collect()),
        ]);
    }

    public function inspect(Booking $booking): View
    {
        abort_unless(in_array($booking->status, ['Ready for Pickup', 'Currently Rented', 'Returned'], true), 404);

        return view('admin.returns.inspect', [
            'title' => 'Periksa pengembalian ' . $booking->reference,
            'booking' => $booking->load(['items', 'user']),
        ]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.booking_item_id' => ['required', 'exists:booking_items,id'],
            'items.*.condition' => ['required', 'in:Good,Minor Wear,Damaged,Missing'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
            'late_charge' => ['nullable', 'integer', 'min:0'],
            'damage_charge' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($booking, $validated, $request) {
            ReturnRecord::create([
                'booking_id' => $booking->id,
                'inspector_id' => $request->user()->id,
                'returned_at' => $validated['returned_at'],
                'late_charge' => $validated['late_charge'] ?? 0,
                'damage_charge' => $validated['damage_charge'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'items' => $validated['items'],
            ]);

            foreach ($validated['items'] as $itemData) {
                $bookingItem = $booking->items()->find($itemData['booking_item_id']);
                if (! $bookingItem) {
                    continue;
                }

                $product = $bookingItem->product;
                if (! $product) {
                    continue;
                }

                match ($itemData['condition']) {
                    'Damaged' => $product->increment('damaged_stock', $bookingItem->quantity),
                    'Missing' => $product->increment('damaged_stock', $bookingItem->quantity),
                    default => null,
                };
            }

            $extra = ($validated['late_charge'] ?? 0) + ($validated['damage_charge'] ?? 0);
            if ($extra > 0) {
                $booking->increment('total_amount', $extra);
            }

            $allGood = collect($validated['items'])->every(
                fn ($i) => in_array($i['condition'], ['Good', 'Minor Wear'], true)
            );

            $booking->update([
                'status' => $allGood ? 'Returned' : 'Returned',
                'returned_at' => $validated['returned_at'],
                'payment_status' => $booking->paid_amount >= $booking->total_amount
                    ? 'Paid'
                    : $booking->payment_status,
            ]);
        });

        session()->flash('toast', ['message' => 'Pengembalian dicatat dan stok diperbarui', 'type' => 'success']);

        return redirect()->route('admin.returns.index');
    }
}
