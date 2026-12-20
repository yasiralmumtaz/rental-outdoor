<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUnits = (int) Product::sum('total_stock');
        $activeRentals = (int) Booking::where('status', 'Currently Rented')->count();
        $pendingVerifications = (int) Payment::where('status', 'Pending Verification')->count();
        $verifiedRevenue = (int) Payment::whereIn('status', ['Paid', 'Partially Paid'])->sum('amount');

        $recentBookings = Booking::with('user')
            ->latest()
            ->take(8)
            ->get();

        $availableUnits = (int) Product::sum('total_stock')
            - (int) Product::sum('maintenance_stock')
            - (int) Product::sum('damaged_stock');
        $reservedUnits = (int) Booking::whereIn('status', [
            'Pending Confirmation', 'Awaiting Payment', 'Payment Verification',
            'Confirmed', 'Ready for Pickup', 'Currently Rented',
        ])->withSum('items as reserved_sum', 'quantity')->get()
            ->sum(fn ($b) => (int) ($b->reserved_sum ?? 0));
        $rentedUnits = (int) Booking::where('status', 'Currently Rented')
            ->withSum('items as rented_sum', 'quantity')->get()
            ->sum(fn ($b) => (int) ($b->rented_sum ?? 0));
        $maintenanceUnits = (int) Product::sum('maintenance_stock');
        $damagedUnits = (int) Product::sum('damaged_stock');

        $monthlyRevenue = Payment::whereIn('status', ['Paid', 'Partially Paid'])
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('amount');

        $monthlyBookings = Booking::where('created_at', '>=', now()->startOfMonth())->count();

        $statusDistribution = Booking::select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'totalUnits' => $totalUnits,
            'activeRentals' => $activeRentals,
            'pendingVerifications' => $pendingVerifications,
            'verifiedRevenue' => $verifiedRevenue,
            'recentBookings' => $recentBookings,
            'inventory' => [
                'available' => max(0, $availableUnits - $reservedUnits - $rentedUnits),
                'reserved' => $reservedUnits,
                'rented' => $rentedUnits,
                'maintenance' => $maintenanceUnits,
                'damaged' => $damagedUnits,
            ],
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyBookings' => $monthlyBookings,
            'statusDistribution' => $statusDistribution,
        ]);
    }
}
