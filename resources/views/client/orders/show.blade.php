@extends('client.layout')
@section('title', 'Order #'.$order->id.' - TifawinSouk')

@section('content')
    <a href="{{ route('client.orders.index') }}" class="text-indigo-600">&larr; My orders</a>
    <h1 class="mb-2 mt-4 text-2xl font-bold">Order #{{ $order->id }}</h1>
    <p class="mb-6 text-gray-700">
        Status: <strong>{{ ucfirst($order->status) }}</strong> ·
        Placed {{ $order->created_at->format('d/m/Y H:i') }} · Payment: cash on delivery<br>
        Delivery: {{ $order->customer_name }}, {{ $order->address }} ({{ $order->phone }})
    </p>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="min-w-full divide-y">
            <thead><tr class="text-left text-sm uppercase text-gray-500">
                <th class="px-4 py-3">Product</th><th class="px-4 py-3">Quantity</th>
                <th class="px-4 py-3">Price at purchase</th><th class="px-4 py-3">Subtotal</th>
            </tr></thead>
            <tbody class="divide-y">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->product_name }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">{{ number_format($item->price_at_purchase, 2) }} DH</td>
                        <td class="px-4 py-3">{{ number_format($item->subtotal(), 2) }} DH</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex items-center justify-between">
        <p class="text-lg font-bold">Total: {{ number_format($order->total, 2) }} DH</p>
        @if ($order->isCancellable())
            <form method="POST" action="{{ route('client.orders.destroy', $order) }}"
                  onsubmit="return confirm('Cancel this order? Stock will be restored.')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded bg-red-600 px-4 py-2 text-white">Cancel order</button>
            </form>
        @endif
    </div>
@endsection
