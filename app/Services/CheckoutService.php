<?php

namespace App\Services;

use App\Constants\OrderConstants;
use App\Models\Address;
use App\Models\Basket;
use App\Models\Coupon;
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

    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly PaymentService $paymentService,
    ) {
    }

    public function checkout(User $user, int $shippingType, int $addressId, ?string $couponCode = null): array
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

        return DB::transaction(function () use ($user, $method, $addressId, $couponCode) {
            $baskets = Basket::query()
                ->where('user_id', $user->id)
                ->where('status', 'created')
                ->with(['product', 'variant'])
                ->lockForUpdate()
                ->get();

            if ($baskets->isEmpty()) {
                throw new RuntimeException('Your shopping cart is empty');
            }

            $items = collect();
            $subtotal = 0;

            foreach ($baskets as $basket) {
                $product = $basket->product;

                if (! $product) {
                    throw new RuntimeException('One of the basket items is no longer available.');
                }

                $unitPrice = $basket->variant?->price ?? $product->price;
                $subtotal += $unitPrice * $basket->count;

                if ($basket->product_variant_id) {
                    $variant = $basket->variant;
                    if (! $variant || $variant->inventory < $basket->count) {
                        throw new RuntimeException("Insufficient variant inventory for {$product->title}.");
                    }
                } elseif ($this->inventoryService->available($product) < $basket->count) {
                    throw new RuntimeException("Insufficient inventory for {$product->title}.");
                }

                $items->push([
                    'product' => $product,
                    'quantity' => $basket->count,
                    'variant_id' => $basket->product_variant_id,
                    'unit_price' => $unitPrice,
                ]);
            }

            $discount = 0;
            $normalizedCoupon = $couponCode ? strtoupper(trim($couponCode)) : null;

            if ($normalizedCoupon) {
                $coupon = Coupon::query()
                    ->where('code', $normalizedCoupon)
                    ->where('is_active', true)
                    ->first();

                if (! $coupon || ! $coupon->isValidFor($subtotal)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['The coupon code is invalid or expired.'],
                    ]);
                }

                $discount = $coupon->calculateDiscount($subtotal);
            }

            $total = max(0, $subtotal - $discount);

            $order = Order::query()->create([
                'code' => (string) random_int(100000, 999999),
                'user_id' => $user->id,
                'address_id' => $addressId,
                'method' => $method,
                'status' => OrderConstants::PENDING_PAYMENT,
                'total_amount' => $total,
                'coupon_code' => $normalizedCoupon,
                'discount_amount' => $discount,
            ]);

            foreach ($items as $item) {
                OrderProduct::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_variant_id' => $item['variant_id'],
                    'count' => $item['quantity'],
                    'price' => $item['unit_price'],
                ]);
            }

            $this->inventoryService->reserveForOrder(
                $order,
                $items,
                (int) config('payment.reservation_minutes', 15)
            );

            if ($normalizedCoupon) {
                Coupon::query()->where('code', $normalizedCoupon)->increment('used_count');
            }

            Basket::query()
                ->where('user_id', $user->id)
                ->where('status', 'created')
                ->update(['status' => 'pending_payment']);

            $payment = $this->paymentService->initiate($order->fresh());

            $user->notifications()->create([
                'title' => 'Order awaiting payment',
                'description' => "Order {$order->code} is waiting for payment.",
            ]);

            return [
                'order' => $order->load('products.product', 'address', 'payments'),
                'payment' => $payment,
            ];
        });
    }
}
