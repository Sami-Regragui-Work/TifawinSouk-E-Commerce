@extends('client.layout')
@section('title', $product->name.' - TifawinSouk')

@section('content')
    <a href="{{ route('client.products.index') }}" class="text-indigo-600">&larr; Catalogue</a>

    <article class="mt-4 rounded bg-white p-6 shadow">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                 class="mb-4 max-h-80 w-full rounded object-cover">
        @endif
        <p class="text-xs uppercase text-gray-500">
            {{ $product->category?->name ?? 'Uncategorised' }} · Ref. {{ $product->reference }}
        </p>
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <p class="mt-2 text-gray-700">{{ $product->short_description }}</p>
        <p class="mt-4 text-xl font-bold">{{ number_format($product->price, 2) }} DH</p>
        <p class="{{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
            {{ $product->stock > 0 ? "In stock ({$product->stock} available)" : 'Out of stock' }}
        </p>

        @if ($product->stock > 0)
            <form method="POST" action="{{ route('client.cart.store', $product) }}"
                  class="mt-4 flex items-end gap-3">
                @csrf
                <label class="flex flex-col text-sm">Quantity
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                           class="w-24 rounded border px-3 py-2">
                </label>
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Add to cart</button>
            </form>
        @endif
    </article>
@endsection
