<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $items = CartController::items($request);

        if ($items->isEmpty()) {
            return redirect()->route('client.cart.index')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        return view('client.orders.checkout', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => $item['product']->price * $item['quantity']),
        ]);
    }

    /**
     * Place the order (cash on delivery - no payment gateway in this project).
     * Stock is re-checked under row locks, prices are snapshotted on the
     * order items, and the cart is emptied, all in one transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = $request->session()->get('cart', []);

        $order = DB::transaction(function () use ($request, $validated, $cart) {
            if (empty($cart)) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $order = Order::create([
                ...$validated,
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'total' => 0,
            ]);

            $total = 0;

            foreach ($cart as $productId => $quantity) {
                $product = Product::whereKey($productId)->lockForUpdate()->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'One product in your cart is no longer available.',
                    ]);
                }

                if ((int) $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Only {$product->stock} unit(s) of {$product->name} left in stock.",
                    ]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => (int) $quantity,
                    'price_at_purchase' => $product->price,
                ]);

                $product->decrement('stock', (int) $quantity);
                $total += $product->price * (int) $quantity;
            }

            $order->update(['total' => $total]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('client.orders.show', $order)
            ->with('success', 'Order placed successfully! Payment is cash on delivery.');
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load('items');

        return view('client.orders.show', compact('order'));
    }

    /** Cancel a still-pending order and put its quantities back into stock. */
    public function destroy(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (! $order->isCancellable()) {
            return back()->withErrors([
                'order' => "An order with status \"{$order->status}\" can no longer be cancelled.",
            ]);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                Product::withTrashed()->whereKey($item->product_id)
                    ->increment('stock', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);
        });

        return redirect()->route('client.orders.index')
            ->with('success', 'Order cancelled; stock restored.');
    }
}
