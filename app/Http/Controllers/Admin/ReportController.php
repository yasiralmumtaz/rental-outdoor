<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $range = $request->query('range', 'month');

        [$from, $to] = match ($range) {
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'custom' => [
                $request->query('from') ? Carbon::parse($request->query('from')) : now()->startOfMonth(),
                $request->query('to') ? Carbon::parse($request->query('to')) : now()->endOfMonth(),
            ],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };

        $bookings = Booking::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()]);

        $bookingCount = (clone $bookings)->count();
        $revenue = (clone $bookings)->sum('paid_amount');
        $dpRevenue = Payment::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->where('payment_type', 'dp')
            ->whereIn('status', ['Paid', 'Partially Paid'])
            ->sum('amount');
        $fullRevenue = Payment::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->where('payment_type', 'full')
            ->whereIn('status', ['Paid', 'Partially Paid'])
            ->sum('amount');

        $rentedTotals = \DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->whereBetween('bookings.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->select('booking_items.product_id', \DB::raw('SUM(booking_items.quantity) as times_rented'))
            ->groupBy('booking_items.product_id');

        $topProducts = Product::query()
            ->joinSub($rentedTotals, 'rented', function ($join) {
                $join->on('products.id', '=', 'rented.product_id');
            })
            ->select('products.*', 'rented.times_rented')
            ->orderByDesc('rented.times_rented')
            ->take(10)
            ->get();

        $statusDistribution = Booking::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $dailyBookings = Booking::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->selectRaw("DATE(created_at) as day, count(*) as total")
            ->groupByRaw("DATE(created_at)")
            ->orderBy('day')
            ->get();

        return view('admin.reports', [
            'title' => 'Laporan',
            'range' => $range,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'bookingCount' => $bookingCount,
            'revenue' => $revenue,
            'dpRevenue' => $dpRevenue,
            'fullRevenue' => $fullRevenue,
            'topProducts' => $topProducts,
            'statusDistribution' => $statusDistribution,
            'dailyBookings' => $dailyBookings,
        ]);
    }
}
