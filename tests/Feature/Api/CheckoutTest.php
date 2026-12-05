<?php

namespace Tests\Feature\Api;

use App\Models\Address;
use App\Models\Basket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_pending_payment_and_reserves_inventory(): void
    {
        config(['payment.driver' => 'zarinpal_demo']);

        $user = User::factory()->notAdmin()->create();
        Sanctum::actingAs($user);

        $product = Product::query()->create([
            'user_id' => $user->id,
            'title' => 'Sample product',
            'slug' => 'sample-product',
            'description' => 'Demo',
            'price' => 1500,
            'inventory' => 5,
            'reserved' => 0,
            'image' => null,
        ]);

        $address = Address::query()->create([
            'user_id' => $user->id,
            'address' => 'Main street 1',
            'city' => 'Tehran',
            'state' => 'Tehran',
            'zip_code' => '12345',
            'county' => 'Central',
            'is_default' => true,
        ]);

        Basket::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'count' => 2,
            'status' => 'created',
        ]);

        $response = $this->postJson(route('api.basket.buy'), [
            'shipping_type' => 3,
            'address_id' => $address->id,
        ]);

        $response->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('result.status', 'pending_payment');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending_payment',
            'method' => 'express',
            'total_amount' => 3000,
        ]);

        $this->assertSame(5, $product->fresh()->inventory);
        $this->assertSame(2, $product->fresh()->reserved);
        $this->assertDatabaseCount('payments', 1);
        $this->assertSame('pending_payment', Basket::query()->first()->status);
    }

    public function test_demo_payment_commits_inventory(): void
    {
        config(['payment.driver' => 'stripe_demo']);

        $user = User::factory()->notAdmin()->create();
        Sanctum::actingAs($user);

        $product = Product::query()->create([
            'user_id' => $user->id,
            'title' => 'Sample product',
            'slug' => 'sample-product',
            'description' => 'Demo',
            'price' => 1000,
            'inventory' => 4,
            'reserved' => 0,
        ]);

        $address = Address::query()->create([
            'user_id' => $user->id,
            'address' => 'Main street 1',
            'city' => 'Tehran',
            'state' => 'Tehran',
            'zip_code' => '12345',
            'county' => 'Central',
        ]);

        Basket::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'count' => 1,
            'status' => 'created',
        ]);

        $buy = $this->postJson(route('api.basket.buy'), [
            'shipping_type' => 0,
            'address_id' => $address->id,
        ])->assertOk();

        $reference = $buy->json('result.payment.reference');
        $this->assertNotEmpty($reference);

        $this->getJson(route('api.payments.demo', ['reference' => $reference, 'action' => 'pay']))
            ->assertOk()
            ->assertJsonPath('result.status', Payment::STATUS_PAID);

        $this->assertDatabaseHas('orders', [
            'code' => $buy->json('result.code'),
            'status' => 'success',
        ]);

        $this->assertSame(3, $product->fresh()->inventory);
        $this->assertSame(0, $product->fresh()->reserved);
        $this->assertSame('paid', Basket::query()->first()->status);
        $this->assertInstanceOf(Order::class, Order::query()->first());
    }

    public function test_checkout_rejects_empty_basket(): void
    {
        $user = User::factory()->notAdmin()->create();
        Sanctum::actingAs($user);

        $address = Address::query()->create([
            'user_id' => $user->id,
            'address' => 'Main street 1',
            'city' => 'Tehran',
            'state' => 'Tehran',
            'zip_code' => '12345',
            'county' => 'Central',
        ]);

        $this->postJson(route('api.basket.buy'), [
            'shipping_type' => 0,
            'address_id' => $address->id,
        ])->assertStatus(422);
    }

    public function test_expired_reservation_is_released(): void
    {
        $user = User::factory()->notAdmin()->create();
        $product = Product::query()->create([
            'user_id' => $user->id,
            'title' => 'Timed product',
            'slug' => 'timed-product',
            'description' => 'Demo',
            'price' => 500,
            'inventory' => 3,
            'reserved' => 1,
        ]);

        $order = Order::query()->create([
            'code' => '999001',
            'user_id' => $user->id,
            'address_id' => Address::query()->create([
                'user_id' => $user->id,
                'address' => 'A',
                'city' => 'B',
                'state' => 'C',
                'zip_code' => '1',
                'county' => 'D',
            ])->id,
            'method' => 'economy',
            'status' => 'pending_payment',
            'total_amount' => 500,
        ]);

        \App\Models\InventoryReservation::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'status' => 'reserved',
            'expires_at' => now()->subMinute(),
        ]);

        Payment::query()->create([
            'order_id' => $order->id,
            'driver' => 'zarinpal_demo',
            'reference' => 'zp_expired_test',
            'amount' => 500,
            'status' => 'pending',
        ]);

        app(\App\Services\InventoryService::class)->releaseExpired();

        $this->assertSame(0, $product->fresh()->reserved);
        $this->assertSame('cancelled', $order->fresh()->status);
    }
}
