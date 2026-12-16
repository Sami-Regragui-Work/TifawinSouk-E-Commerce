<aside>
    <nav>
        <ul>
            <li>
                <div>
                    📍<span>TifawinSouk Admin</span>
                </div>
            </li>
            <li><a href="{{ route('admin.products.index') }}">📦 <span>Products</span></a></li>
            <li><a href="{{ route('admin.categories.index') }}">📁 <span>Categories</span></a></li>
            <li><a href="{{ route('admin.users.index') }}">👥 <span>Users</span></a></li>
            <li><a href="{{ route('admin.orders.index') }}">🧾 <span>Orders</span></a></li>
            <li><a href="{{ route('client.products.index') }}">🛒 <span>Shop</span></a></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">🚪 <span>Logout ({{ auth()->user()->name }})</span></button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
