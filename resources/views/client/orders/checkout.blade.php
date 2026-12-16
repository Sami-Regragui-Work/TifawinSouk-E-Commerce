@extends('client.layout')
@section('title', 'Checkout - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Checkout</h1>
    <p class="mb-4 text-gray-700">Payment is <strong>cash on delivery</strong>.</p>

    <div class="mb-6 rounded bg-white p-4 shadow">
        <ul class="divide-y">
            @foreach ($items as $item)
                <li class="flex justify-between py-2">
                    <span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                    <span>{{ number_format($item['product']->price * $item['quantity'], 2) }} DH</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-3 text-right font-bold">Total: {{ number_format($total, 2) }} DH</p>
    </div>

    <form method="POST" action="{{ route('client.orders.store') }}"
          class="flex max-w-lg flex-col gap-4 rounded bg-white p-4 shadow">
        @csrf
        <label class="flex flex-col text-sm">Full name
            <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name) }}"
                   class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Phone
            <input type="tel" name="phone" required value="{{ old('phone') }}" class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Delivery address
            <input type="text" name="address" required value="{{ old('address') }}" class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Note (optional)
            <textarea name="note" class="rounded border px-3 py-2">{{ old('note') }}</textarea>
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-5 py-2 text-white">Place order</button>
    </form>
@endsection
