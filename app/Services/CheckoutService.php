<?php

namespace App\Services;

use App\Constants\OrderConstants;
use App\Models\Address;
use App\Models\Basket;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CheckoutService
{
    private const SHIPPING_METHODS = [
        0 => 'economy',
        1 => 'regular',
        2 => 'cargo',
        3 => 'express',
    ];

    public function checkout(User $user, int $shippingType, int $addressId): Order
    {
        $method = self::SHIPPING_METHODS[$shippingType] ?? null;

        if ($method === null) {
            throw ValidationException::withMessages([
                'shipping_type' => ['Invalid shipping type.'],
            ]);
        }

        $addressBelongsToUser = Address::query()
            ->where('id', $addressId)
            ->where('user_id', $user->id)
            ->exists();

        if (! $addressBelongsToUser) {
            throw ValidationException::withMessages([
                'address_id' => ['The selected address is invalid.'],
            ]);
        }

        return DB::transaction(function () use ($user, $method, $addressId) {
            $baskets = Basket::query()
                ->where('user_id', $user->id)
                ->where('status', 'created')
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($baskets->isEmpty()) {
                throw new RuntimeException('Your shopping cart is empty');
            }

            foreach ($baskets as $basket) {
                $product = $basket->product;

                if (! $product) {
                    throw new RuntimeException('One of the basket items is no longer available.');
                }

                if ($product->inventory < $basket->count) {
                    throw new RuntimeException("Insufficient inventory for {$product->title}.");
                }
            }

            $order = Order::query()->create([
                'code' => (string) random_int(100000, 999999),
                'user_id' => $user->id,
                'address_id' => $addressId,
                'method' => $method,
                'status' => OrderConstants::SUCCESS,
            ]);

            foreach ($baskets as $basket) {
                /** @var Product $product */
                $product = $basket->product;

                OrderProduct::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'count' => $basket->count,
                    'price' => $product->price,
                ]);

                $product->decrement('inventory', $basket->count);
            }

            Basket::query()
                ->where('user_id', $user->id)
                ->where('status', 'created')
                ->update(['status' => 'paid']);

            $user->notifications()->create([
                'title' => 'Order placed',
                'description' => "Your order {$order->code} was placed successfully.",
            ]);

            return $order->load('products.product', 'address');
        });
    }
}
