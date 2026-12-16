@extends('client.layout')
@section('title', 'My orders - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">My orders</h1>

    @if ($orders->isEmpty())
        <p>No orders yet. <a href="{{ route('client.products.index') }}" class="text-indigo-600">Browse the catalogue</a></p>
    @else
        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y">
                <thead><tr class="text-left text-sm uppercase text-gray-500">
                    <th class="px-4 py-3">N°</th><th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Items</th><th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Total</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody class="divide-y">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-4 py-3">#{{ $order->id }}</td>
                            <td class="px-4 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $order->items->sum('quantity') }}</td>
                            <td class="px-4 py-3">{{ ucfirst($order->status) }}</td>
                            <td class="px-4 py-3">{{ number_format($order->total, 2) }} DH</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('client.orders.show', $order) }}" class="text-indigo-600">Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
