<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Session cart (guests included): session key "cart" maps product id => quantity.
 * Quantities are always re-validated against current stock.
 */
class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $this->items($request);

        return view('client.cart.index', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => $item['product']->price * $item['quantity']),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);
        $quantity = ($cart[$product->id] ?? 0) + ($validated['quantity'] ?? 1);
        $this->assertInStock($product, $quantity);

        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart = $request->session()->get('cart', []);

        if ($validated['quantity'] === 0) {
            unset($cart[$product->id]);
        } else {
            $this->assertInStock($product, $validated['quantity']);
            $cart[$product->id] = $validated['quantity'];
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', "{$product->name} removed from your cart.");
    }

    /** Cart lines with live product data; stale (deleted) products are dropped. */
    public static function items(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::with('category')->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = collect($cart)
            ->filter(fn ($quantity, $id) => $products->has($id))
            ->map(fn ($quantity, $id) => ['product' => $products[$id], 'quantity' => (int) $quantity])
            ->values();

        if ($items->count() !== count($cart)) {
            $request->session()->put('cart', $items->mapWithKeys(
                fn ($item) => [$item['product']->id => $item['quantity']]
            )->all());
        }

        return $items;
    }

    private function assertInStock(Product $product, int $quantity): void
    {
        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => $product->stock > 0
                    ? "Only {$product->stock} unit(s) of {$product->name} left in stock."
                    : "{$product->name} is out of stock.",
            ]);
        }
    }
}
