<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    Role::create(['name' => 'admin']);
    Role::create(['name' => 'client']);
});

test('guests can browse, search and filter the catalogue', function () {
    $electronics = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);
    $earbuds = Product::factory()->create([
        'name' => 'Wireless Earbuds', 'category_id' => $electronics->id, 'price' => 249, 'stock' => 5,
    ]);
    Product::factory()->create(['name' => 'Cotton Hoodie', 'price' => 199, 'stock' => 0]);

    $this->get('/')->assertOk()->assertSee('Wireless Earbuds')->assertSee('Cotton Hoodie');
    $this->get(route('client.products.index', ['q' => 'earbuds']))
        ->assertOk()->assertSee('Wireless Earbuds')->assertDontSee('Cotton Hoodie');
    $this->get(route('client.products.index', ['category' => 'electronics']))
        ->assertOk()->assertSee('Wireless Earbuds')->assertDontSee('Cotton Hoodie');
    $this->get(route('client.products.index', ['max_price' => 200]))
        ->assertOk()->assertDontSee('Wireless Earbuds')->assertSee('Cotton Hoodie');
    $this->get(route('client.products.index', ['in_stock' => 1]))
        ->assertOk()->assertSee('Wireless Earbuds')->assertDontSee('Cotton Hoodie');
    $this->get(route('client.products.show', $earbuds))
        ->assertOk()->assertSee('Wireless Earbuds')->assertSee('249.00 DH');
});

test('guests can fill a session cart but not beyond stock', function () {
    $product = Product::factory()->create(['stock' => 3]);

    $this->post(route('client.cart.store', $product), ['quantity' => 2])
        ->assertRedirect()->assertSessionHas('cart', [$product->id => 2]);
    $this->post(route('client.cart.store', $product), ['quantity' => 2])
        ->assertSessionHasErrors('quantity');

    $this->withSession(['cart' => [$product->id => 2]])
        ->get(route('client.cart.index'))->assertOk()->assertSee($product->name);
    $this->withSession(['cart' => [$product->id => 2]])
        ->patch(route('client.cart.update', $product), ['quantity' => 0])
        ->assertSessionHas('cart', []);
});

test('checkout requires login, snapshots prices and decrements stock', function () {
    $product = Product::factory()->create(['price' => 100, 'stock' => 4]);
    $client = User::factory()->client()->create();

    $this->withSession(['cart' => [$product->id => 2]])
        ->get(route('client.orders.checkout'))->assertRedirect(route('login'));

    $this->actingAs($client)->withSession(['cart' => [$product->id => 2]])
        ->post(route('client.orders.store'), [
            'customer_name' => 'Demo Client', 'phone' => '0600000000', 'address' => 'Salé',
        ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->status)->toBe('pending')
        ->and((float) $order->total)->toBe(200.0)
        ->and($order->items->first()->price_at_purchase)->toBe('100.00')
        ->and($product->fresh()->stock)->toBe(2);

    // Repricing afterwards must not change the placed order.
    $product->update(['price' => 150]);
    $this->actingAs($client)->get(route('client.orders.show', $order))
        ->assertOk()->assertSee('200.00 DH');
});

test('checkout with an empty cart or insufficient stock creates no order', function () {
    $client = User::factory()->client()->create();
    $product = Product::factory()->create(['stock' => 1]);
    $payload = ['customer_name' => 'A', 'phone' => '0600000000', 'address' => 'Salé'];

    $this->actingAs($client)->post(route('client.orders.store'), $payload)
        ->assertSessionHasErrors('cart');
    $this->actingAs($client)->withSession(['cart' => [$product->id => 5]])
        ->post(route('client.orders.store'), $payload)->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0)->and($product->fresh()->stock)->toBe(1);
});

test('only the owner can see an order and cancelling a pending order restores stock', function () {
    $owner = User::factory()->client()->create();
    $other = User::factory()->client()->create();
    $product = Product::factory()->create(['stock' => 3]);

    $this->actingAs($owner)->withSession(['cart' => [$product->id => 2]])
        ->post(route('client.orders.store'), [
            'customer_name' => 'A', 'phone' => '0600000000', 'address' => 'Salé',
        ]);
    $order = Order::firstOrFail();
    expect($product->fresh()->stock)->toBe(1);

    $this->actingAs($other)->get(route('client.orders.show', $order))->assertForbidden();
    $this->actingAs($other)->delete(route('client.orders.destroy', $order))->assertForbidden();

    $this->actingAs($owner)->delete(route('client.orders.destroy', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe('cancelled')
        ->and($product->fresh()->stock)->toBe(3);

    // Cancelling twice must not restore stock twice.
    $this->actingAs($owner)->delete(route('client.orders.destroy', $order))
        ->assertSessionHasErrors('order');
    expect($product->fresh()->stock)->toBe(3);
});

test('admin area is admin-only and registration creates a client', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    $this->get(route('admin.products.index'))->assertRedirect(route('login'));
    $this->actingAs($client)->get(route('admin.products.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();

    $this->post(route('logout'));
    $this->post(route('register'), [
        'name' => 'New Client', 'email' => 'new@example.com',
        'password' => 'password123', 'password_confirmation' => 'password123',
    ])->assertRedirect(route('client.products.index'));

    expect(User::where('email', 'new@example.com')->firstOrFail()->role->name)->toBe('client');
    $this->assertAuthenticated();
});

test('admin can move an order through statuses and cancelling restores stock once', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();
    $product = Product::factory()->create(['price' => 50, 'stock' => 2]);

    $this->actingAs($client)->withSession(['cart' => [$product->id => 2]])
        ->post(route('client.orders.store'), [
            'customer_name' => 'A', 'phone' => '0600000000', 'address' => 'Salé',
        ]);
    $order = Order::firstOrFail();
    expect($product->fresh()->stock)->toBe(0);

    $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'confirmed'])
        ->assertRedirect();
    expect($order->fresh()->status)->toBe('confirmed');

    $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])
        ->assertRedirect();
    expect($order->fresh()->status)->toBe('cancelled')
        ->and($product->fresh()->stock)->toBe(2);

    $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'pending'])
        ->assertSessionHasErrors('status');
    expect($order->fresh()->status)->toBe('cancelled')
        ->and($product->fresh()->stock)->toBe(2);
});

test('admin can create a product without an image and cannot delete their own account', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)->post(route('admin.products.store'), [
        'name' => 'No Image Product', 'reference' => 'NOIMG-1',
        'short_description' => 'Created without an image URL.',
        'price' => 10, 'stock' => 1, 'category_id' => $category->id,
    ])->assertRedirect(route('admin.products.index'));
    $this->assertDatabaseHas('products', ['reference' => 'NOIMG-1', 'image_url' => null]);

    $this->actingAs($admin)->delete(route('admin.users.delete', $admin))
        ->assertSessionHasErrors('user');
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});
