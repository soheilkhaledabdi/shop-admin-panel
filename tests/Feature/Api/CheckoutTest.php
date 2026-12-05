<?php

namespace Tests\Feature\Api;

use App\Models\Address;
use App\Models\Basket;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_checkout_basket_and_inventory_decreases(): void
    {
        $user = User::factory()->notAdmin()->create();
        Sanctum::actingAs($user);

        $product = Product::query()->create([
            'user_id' => $user->id,
            'title' => 'Sample product',
            'slug' => 'sample-product',
            'description' => 'Demo',
            'price' => 1500,
            'inventory' => 5,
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
            ->assertJsonPath('alert.title', 'Success');

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'address_id' => $address->id,
            'method' => 'express',
            'status' => 'success',
        ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);

        $this->assertDatabaseHas('order_products', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'count' => 2,
            'price' => 1500,
        ]);

        $this->assertSame(3, $product->fresh()->inventory);
        $this->assertSame('paid', Basket::query()->first()->status);
        $this->assertInstanceOf(OrderProduct::class, $order->products()->first());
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
}
