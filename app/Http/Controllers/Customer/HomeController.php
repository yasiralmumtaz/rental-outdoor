<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $activities = ['Berkemah', 'Mendaki', 'Treking', 'Piknik', 'Perjalanan', 'Backpacking'];

        $featured = Product::where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->take(8)
            ->get();

        if ($featured->count() < 8) {
            $extra = Product::where('is_active', true)
                ->whereNotIn('id', $featured->pluck('id'))
                ->with('category')
                ->take(8 - $featured->count())
                ->get();
            $featured = $featured->concat($extra);
        }

        $packages = Package::where('is_active', true)
            ->with('items.product')
            ->take(3)
            ->get();

        return view('customer.home', [
            'categories' => $categories,
            'activities' => $activities,
            'featured' => $featured,
            'packages' => $packages,
        ]);
    }
}
