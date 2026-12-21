<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly AvailabilityService $availability)
    {
    }

    public function index(Request $request): View
    {
        $query = Product::where('is_active', true)->with(['category', 'activities']);

        $keyword = trim((string) $request->query('q'));
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $categoryId = $request->query('category');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $activity = $request->query('activity');
        if ($activity) {
            $query->whereHas('activities', fn ($q) => $q->where('name', $activity));
        }

        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        if (is_numeric($minPrice)) {
            $query->where('daily_price', '>=', $minPrice);
        }
        if (is_numeric($maxPrice)) {
            $query->where('daily_price', '<=', $maxPrice);
        }

        $pickup = $request->query('pickup_date');
        $return = $request->query('return_date');
        $dateAvailability = null;
        if ($pickup && $return) {
            $dateAvailability = [
                'pickup_date' => $pickup,
                'return_date' => $return,
            ];
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('daily_price'),
            'price_desc' => $query->orderByDesc('daily_price'),
            'popular' => $query->orderByDesc('rental_count'),
            default => $query->orderByDesc('created_at'),
        };

        $products = $query->paginate(12)->withQueryString();

        if ($dateAvailability) {
            foreach ($products as $product) {
                $product->available_qty = $this->availability->availableQty(
                    $product,
                    $dateAvailability['pickup_date'],
                    $dateAvailability['return_date']
                );
            }
        }

        return view('customer.catalog', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'activities' => ['Berkemah', 'Mendaki', 'Treking', 'Piknik', 'Perjalanan', 'Backpacking'],
            'filters' => [
                'q' => $keyword,
                'category' => $categoryId,
                'activity' => $activity,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'pickup_date' => $pickup,
                'return_date' => $return,
                'sort' => $sort,
            ],
            'dateAvailability' => $dateAvailability,
        ]);
    }
}
