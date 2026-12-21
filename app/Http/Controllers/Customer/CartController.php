<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartSession;
use App\Services\BookingCalculationService;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly BookingCalculationService $calculation,
    ) {
    }

    public function index(): View
    {
        $cart = CartSession::current();

        return view('customer.cart', [
            'cart' => $cart,
            'subtotal' => $cart->subtotal(),
            'days' => $cart->rentalDays(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
        ]);

        $cart = CartSession::current();

        try {
            $cart->add(
                productId: (int) $validated['product_id'],
                quantity: (int) $validated['quantity'],
                pickupDate: $validated['pickup_date'],
                returnDate: $validated['return_date'],
            );
        } catch (\RuntimeException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }

        session()->flash('toast', ['message' => 'Ditambahkan ke keranjang', 'type' => 'success']);

        return redirect()->route('cart.index');
    }

    public function update(Request $request, string $item): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = CartSession::current();

        try {
            $cart->updateQuantity($item, (int) $validated['quantity']);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }

        return back();
    }

    public function destroy(string $item): RedirectResponse
    {
        CartSession::current()->remove($item);

        session()->flash('toast', ['message' => 'Item dihapus dari keranjang', 'type' => 'info']);

        return back();
    }
}
