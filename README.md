# 🛒 TifawinSouk — E-Commerce

A Laravel MVC e-commerce application for a Moroccan SME: a public catalogue with search and filters, a session cart, cash-on-delivery checkout with order tracking, and an admin back-office for products, categories, users and orders.

> **Honest scope:** payment is cash on delivery only — there is **no online payment gateway, no password-reset email flow, no product image upload** (products take an optional image URL) **and no REST API**. See [Known gaps](#known-gaps).

---

## 📋 Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Technologies Used](#technologies-used)
- [Project Structure](#project-structure)
- [Getting Started](#getting-started)
- [Routes](#routes)
- [Testing](#testing)
- [Known gaps](#known-gaps)
- [Author](#author)
- [License](#license)

---

## <div id="overview">🎯 Overview</div>

TifawinSouk ("tifawin" = light, "souk" = market) is the first iteration of a souk/marketplace project, built as a monolithic Laravel application. Two roles share one codebase: **clients** browse the catalogue, fill a cart and place orders; **admins** manage the catalogue, the user accounts and the order lifecycle from a back-office. Order items snapshot the product name and price at purchase time, so an order stays correct even if the product is later renamed, repriced or deleted.

Design diagrams (ERD, class diagram, use-case diagram) are kept in `diagrammes/`.

## <div id="key-features">🛠 Key Features</div>

**1. Public catalogue**

- `/` and `/client/products` list the catalogue with search (name, reference, description), category filter, min/max price, in-stock-only toggle, sorting (newest, price, name) and pagination that keeps the active filters.
- `/client/products/{product}` shows the product detail: category, reference, description, price in DH, live stock state and a quantity picker.
- Guests can browse and fill a cart; placing an order asks them to log in or register.

**2. Cart & checkout (client)**

- Session cart (no account needed to fill it): add, update quantity (0 removes the line) and remove, always validated against current stock.
- Checkout (`/client/orders/checkout`) collects name, phone and delivery address. Placing the order runs in one transaction: stock is re-checked under row locks, `price_at_purchase` is snapshotted per item, stock is decremented and the cart is emptied. An empty cart or insufficient stock creates no order.
- My Orders list and order detail with status; a still-pending order can be cancelled by its owner, which restores stock exactly once. Other users' orders return `403`.

**3. Authentication & roles**

- Register (name, email, confirmed password — self-registration always creates a **client**), login with optional "remember me", logout. Passwords are hashed server-side; the admin user form never renders a password back.
- The whole `/admin` area is behind `auth` + an `admin` middleware: guests are redirected to login, clients get `403`.

**4. Administration**

- Products, categories and users: full CRUD with server-side validation (unique slug/reference/email, price and stock `>= 0`, confirmed passwords), paginated tables and success/error notifications. An admin cannot delete their own account.
- Orders: list with status filter, detail with client contact and delivery info, and status updates through `pending → confirmed → shipped → delivered`, or `cancelled` (restores stock). Cancelled and delivered orders are final.
- Categories and products use **soft deletes**.
- Seeders and factories populate roles, demo accounts and a small demo catalogue so the shop is not empty on first run; seeders are idempotent (`updateOrCreate`/`firstOrCreate`) and can be re-run safely.

## <div id="technologies-used">💻 Technologies Used</div>

- PHP 8.2+ (the locked dependencies currently resolve to packages requiring PHP 8.4), Laravel 12
- Blade templates + Tailwind CSS 4, built with Vite (pages also render without a frontend build)
- MySQL by default (`.env.example`); SQLite works for local development and is used by the test suite
- Pest 4 for tests

## <div id="project-structure">📁 Project Structure</div>

```
📦 TifawinSouk-E-Commerce
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Product, Category, User, Order CRUD/status
│   │   │   ├── Auth/           # Login, register, logout
│   │   │   └── Client/         # Catalogue, session cart, checkout/orders
│   │   └── Middleware/         # AdminMiddleware (role guard)
│   └── Models/                 # Role, User, Category, Product, Order, OrderItem
├── database/
│   ├── factories/              # Role, User, Category, Product, Order
│   ├── migrations/             # roles, users, categories, products, orders, order_items
│   └── seeders/                # Roles, categories, demo users, demo products
├── diagrammes/                 # ERD, class and use-case diagrams (PNG)
├── resources/views/
│   ├── admin/                  # Back-office layout, sidebar, CRUD + order pages
│   ├── auth/                   # Login / register
│   └── client/                 # Catalogue, product detail, cart, checkout, orders
├── routes/web.php
└── tests/Feature/              # Storefront, cart, checkout, auth, admin tests
```

**Data model:** a `role` groups `users`; a `category` groups `products`; a user has many `orders`, each with many `order_items` (product, quantity, snapshotted name and `price_at_purchase`). Deleting a category soft-deletes it; its products stay in the catalogue without a visible category until it is restored.

## <div id="getting-started">📥 Getting Started</div>

**Requirements:** PHP 8.2+ (8.4 for the currently locked dependencies), Composer, MySQL/MariaDB (or SQLite), Node.js + npm for the optional frontend build.

```bash
# 1. Clone and install
git clone https://github.com/Sami-Regragui-Work/TifawinSouk-E-Commerce.git
cd TifawinSouk-E-Commerce
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate
# Edit .env: DB_CONNECTION / DB_HOST / DB_DATABASE / DB_USERNAME / DB_PASSWORD
# (for a zero-setup SQLite run instead: DB_CONNECTION=sqlite, then
#  touch database/database.sqlite and drop the other DB_* lines)

# 3. Database (migrations + demo data)
php artisan migrate --seed

# 4. Frontend assets (optional - pages render without them)
npm install
npm run build        # or: npm run dev

# 5. Run
php artisan serve    # http://localhost:8000
```

**Demo accounts** (local development only — change these passwords before any real deployment):

| Role   | Email                  | Password   |
|--------|------------------------|------------|
| Admin  | `admin@tifawinsouk.ma` | `password` |
| Client | `client@tifawinsouk.ma`| `password` |

The admin lands on the back-office (`/admin/products`); the client lands on the catalogue.

## <div id="routes">🧭 Routes</div>

| Method | Path | Who | Purpose |
|--------|------|-----|---------|
| GET | `/`, `/client/products` | public | Catalogue: search, filters, sort, pagination |
| GET | `/client/products/{product}` | public | Product detail |
| GET/POST/PATCH/DELETE | `/client/cart…` | public | Session cart (stock-validated) |
| GET/POST | `/login`, `/register` | guest | Authentication |
| POST | `/logout` | auth | Logout |
| GET | `/client/orders/checkout` | auth | Checkout form |
| GET/POST | `/client/orders` | auth | My orders / place order |
| GET/DELETE | `/client/orders/{order}` | owner | Order detail / cancel (pending only) |
| GET/POST/PUT/DELETE | `/admin/products`, `/admin/categories`, `/admin/users` | admin | Back-office CRUD |
| GET/PATCH | `/admin/orders`, `/admin/orders/{order}` | admin | Orders list/detail, status update |

## <div id="testing">🧪 Testing</div>

```bash
php artisan test     # or: vendor/bin/pest
```

The suite (10 tests, 76 assertions, in-memory SQLite, no Vite build needed) covers catalogue search/filters/detail, guest cart stock limits, checkout (login required, price snapshot, stock decrement, empty-cart and oversell guards), owner-only orders, cancellation restoring stock exactly once, admin-only back-office, client-role registration, admin order statuses, and product creation without an image.

## <div id="known-gaps">⚠️ Known gaps</div>

- No online payment; checkout is cash on delivery.
- No password-reset or email-verification flow (accounts are created and used directly).
- Product images are an optional external URL, not an upload.
- The cart lives in the session, so it is per-browser and disappears when the session ends; it is not shared across devices.
- No REST API, no email notifications on order placement, no product reviews/ratings.
- Soft-deleted categories/products keep their unique slug/reference, so re-creating the same slug/reference fails validation until the row is restored or force-deleted in the database.

## <div id="author">👤 Author</div>

Sami Regragui — [Sami-Regragui-Work](https://github.com/Sami-Regragui-Work) · YouCode (UM6P)

## <div id="license">📄 License</div>

Educational project. Laravel itself is MIT-licensed (see `composer.json`).

---

**Tech stack:** PHP | Laravel 12 (MVC) | Blade | Tailwind CSS 4 | MySQL/SQLite | Pest
**Goal:** a working souk storefront — catalogue, cart, checkout and admin — with honest, tested scope.
