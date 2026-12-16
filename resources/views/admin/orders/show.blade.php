@extends('admin.layout')
@section('title', 'Order #'.$order->id)

@section('content')
    <div>
        <h1>🧾 Order #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.index') }}">← Back</a>

        <p>
            Client: {{ $order->user?->name }} ({{ $order->user?->email }})<br>
            Delivery: {{ $order->customer_name }}, {{ $order->address }} ({{ $order->phone }})<br>
            Placed {{ $order->created_at->format('d/m/Y H:i') }} · Payment: cash on delivery
            @if ($order->note)
                <br>Note: {{ $order->note }}
            @endif
        </p>

        <table>
            <thead>
                <tr><th>Product</th><th>Quantity</th><th>Price at purchase</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price_at_purchase, 2) }} DH</td>
                        <td>{{ number_format($item->subtotal(), 2) }} DH</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total: {{ number_format($order->total, 2) }} DH</strong></p>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf @method('PATCH')
            <label>Status
                <select name="status">
                    @foreach (\App\Models\Order::STATUSES as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button type="submit">Update status</button>
        </form>
        <p>Cancelling restores stock. Cancelled and delivered orders are final.</p>
    </div>
@endsection
