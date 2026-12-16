<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TifawinSouk')</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="bg-white shadow">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-4 px-4 py-3">
            <a href="{{ route('client.products.index') }}" class="text-lg font-bold">🛒 TifawinSouk</a>
            <a href="{{ route('client.products.index') }}">Catalogue</a>
            <a href="{{ route('client.cart.index') }}">
                Cart ({{ collect(session('cart', []))->sum() }})
            </a>
            @auth
                <a href="{{ route('client.orders.index') }}">My orders</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}">Admin</a>
                @endif
                <span class="ml-auto">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-indigo-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="ml-auto">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @session('success')
            <div class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ $value }}</div>
        @endsession
        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 px-4 py-3 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
