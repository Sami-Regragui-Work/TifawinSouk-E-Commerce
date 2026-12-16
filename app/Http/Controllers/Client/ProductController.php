<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Public catalogue: search, category / price filters, sorting, pagination. */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name'],
            'in_stock' => ['nullable', 'boolean'],
        ]);

        $products = Product::with('category')
            ->when($validated['q'] ?? null, fn ($query, $q) => $query->where(
                fn ($inner) => $inner->where('name', 'like', "%{$q}%")
                    ->orWhere('reference', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
            ))
            ->when($validated['category'] ?? null, fn ($query, $slug) => $query->whereHas(
                'category',
                fn ($inner) => $inner->where('slug', $slug)
            ))
            ->when(isset($validated['min_price']), fn ($query) => $query->where('price', '>=', $validated['min_price']))
            ->when(isset($validated['max_price']), fn ($query) => $query->where('price', '<=', $validated['max_price']))
            ->when($request->boolean('in_stock'), fn ($query) => $query->where('stock', '>', 0))
            ->when(($validated['sort'] ?? 'newest') === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when(($validated['sort'] ?? null) === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when(($validated['sort'] ?? null) === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($validated['sort'] ?? 'newest', ['price_asc', 'price_desc', 'name'], true),
                fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('client.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view('client.products.show', compact('product'));
    }
}
