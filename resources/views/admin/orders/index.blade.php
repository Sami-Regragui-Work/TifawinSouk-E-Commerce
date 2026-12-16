@extends('admin.layout')
@section('title', 'Orders')

@section('content')
    <div>
        <h1>🧾 Orders</h1>

        <form method="GET" action="{{ route('admin.orders.index') }}">
            <label>Status
                <select name="status">
                    <option value="">All</option>
                    @foreach (\App\Models\Order::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button type="submit">Filter</button>
        </form>

        <table>
            <thead>
                <tr><th>N°</th><th>Client</th><th>Date</th><th>Items</th><th>Status</th><th>Total</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user?->name }} ({{ $order->user?->email }})</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>{{ number_format($order->total, 2) }} DH</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}">Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div>{{ $orders->links() }}</div>
    </div>
@endsection
