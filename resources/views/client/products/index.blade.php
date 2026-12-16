@extends('client.layout')
@section('title', 'Catalogue - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Catalogue</h1>

    <form method="GET" action="{{ route('client.products.index') }}"
          class="mb-8 flex flex-wrap items-end gap-3 rounded bg-white p-4 shadow">
        <label class="flex flex-col text-sm">Search
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Name, reference…"
                   class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Category
            <select name="category" class="rounded border px-3 py-2">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }} ({{ $category->products_count }})
                    </option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col text-sm">Min price (DH)
            <input type="number" name="min_price" min="0" step="0.01" value="{{ request('min_price') }}"
                   class="w-28 rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Max price (DH)
            <input type="number" name="max_price" min="0" step="0.01" value="{{ request('max_price') }}"
                   class="w-28 rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Sort
            <select name="sort" class="rounded border px-3 py-2">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                <option value="name" @selected(request('sort') === 'name')>Name</option>
            </select>
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
            In stock only
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Filter</button>
        <a href="{{ route('client.products.index') }}" class="px-2 py-2 text-indigo-600">Reset</a>
    </form>

    @if ($products->isEmpty())
        <p>No product matches your search.</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <article class="rounded bg-white p-4 shadow">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="mb-3 h-40 w-full rounded object-cover">
                    @endif
                    <p class="text-xs uppercase text-gray-500">{{ $product->category?->name ?? 'Uncategorised' }}</p>
                    <h2 class="text-lg font-semibold">
                        <a href="{{ route('client.products.show', $product) }}">{{ $product->name }}</a>
                    </h2>
                    <p class="text-sm text-gray-600">{{ $product->short_description }}</p>
                    <p class="mt-2 font-bold">{{ number_format($product->price, 2) }} DH</p>
                    <p class="text-sm {{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
                        {{ $product->stock > 0 ? "In stock ({$product->stock})" : 'Out of stock' }}
                    </p>
                    @if ($product->stock > 0)
                        <form method="POST" action="{{ route('client.cart.store', $product) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Add to cart</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    @endif
@endsection
