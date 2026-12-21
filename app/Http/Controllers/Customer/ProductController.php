<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly AvailabilityService $availability)
    {
    }

    public function show(Request $request, string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'activities', 'images'])
            ->firstOrFail();

        $pickup = $request->query('pickup_date');
        $return = $request->query('return_date');
        $availableQty = null;

        if ($pickup && $return) {
            $availableQty = $this->availability->availableQty($product, $pickup, $return);
        }

        return view('customer.product', [
            'product' => $product,
            'pickupDate' => $pickup,
            'returnDate' => $return,
            'availableQty' => $availableQty,
        ]);
    }
}
