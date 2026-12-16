@extends('client.layout')
@section('title', 'Cart - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Your cart</h1>

    @if ($items->isEmpty())
        <p>Your cart is empty. <a href="{{ route('client.products.index') }}" class="text-indigo-600">Browse the catalogue</a></p>
    @else
        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y">
                <thead><tr class="text-left text-sm uppercase text-gray-500">
                    <th class="px-4 py-3">Product</th><th class="px-4 py-3">Unit price</th>
                    <th class="px-4 py-3">Quantity</th><th class="px-4 py-3">Subtotal</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody class="divide-y">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('client.products.show', $item['product']) }}" class="font-medium">
                                    {{ $item['product']->name }}
                                </a>
                                <span class="block text-xs text-gray-500">Stock: {{ $item['product']->stock }}</span>
                            </td>
                            <td class="px-4 py-3">{{ number_format($item['product']->price, 2) }} DH</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('client.cart.update', $item['product']) }}"
                                      class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                           min="0" max="{{ $item['product']->stock }}"
                                           class="w-20 rounded border px-2 py-1">
                                    <button type="submit" class="text-indigo-600">Update</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 font-medium">
                                {{ number_format($item['product']->price * $item['quantity'], 2) }} DH
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('client.cart.destroy', $item['product']) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <p class="text-lg font-bold">Total: {{ number_format($total, 2) }} DH</p>
            <a href="{{ route('client.orders.checkout') }}"
               class="rounded bg-indigo-600 px-5 py-2 text-white">Checkout</a>
        </div>
        @guest
            <p class="mt-2 text-sm text-gray-600">You will be asked to log in (or register) to place the order.</p>
        @endguest
    @endif
@endsection
