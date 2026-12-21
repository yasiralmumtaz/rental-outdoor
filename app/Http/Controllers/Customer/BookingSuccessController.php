<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingSuccessController extends Controller
{
    public function show(Request $request, Booking $booking): View
    {
        abort_unless(
            $booking->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        return view('customer.booking-success', [
            'booking' => $booking->load('items', 'payments'),
            'title' => 'Pemesanan dikonfirmasi',
        ]);
    }
}
