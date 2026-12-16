<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client;
use Illuminate\Support\Facades\Route;

// Public catalogue (also the home page)
Route::get('/', [Client\ProductController::class, 'index'])->name('home');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Back-office: admins only
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [Admin\ProductController::class, 'index'])->name('index');
        Route::get('/create', [Admin\ProductController::class, 'create'])->name('create');
        Route::get('/{product}/edit', [Admin\ProductController::class, 'edit'])->name('edit');
        Route::post('/', [Admin\ProductController::class, 'store'])->name('store');
        Route::put('/{product}', [Admin\ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [Admin\ProductController::class, 'destroy'])->name('delete');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('delete');
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('delete');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [Admin\OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [Admin\OrderController::class, 'show'])->name('show');
        Route::patch('/{order}', [Admin\OrderController::class, 'update'])->name('update');
    });
});

// Client storefront
Route::prefix('client')->name('client.')->group(function () {
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [Client\ProductController::class, 'index'])->name('index');
        Route::get('/{product}', [Client\ProductController::class, 'show'])->name('show');
    });

    // Session cart: guests can fill it, checkout asks them to log in.
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [Client\CartController::class, 'index'])->name('index');
        Route::post('/{product}', [Client\CartController::class, 'store'])->name('store');
        Route::patch('/{product}', [Client\CartController::class, 'update'])->name('update');
        Route::delete('/{product}', [Client\CartController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [Client\OrderController::class, 'index'])->name('index');
        Route::get('/checkout', [Client\OrderController::class, 'checkout'])->name('checkout');
        Route::post('/', [Client\OrderController::class, 'store'])->name('store');
        Route::get('/{order}', [Client\OrderController::class, 'show'])->name('show');
        Route::delete('/{order}', [Client\OrderController::class, 'destroy'])->name('destroy');
    });
});
