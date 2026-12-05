<?php

namespace App\Services;

use App\Models\InventoryReservation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use RuntimeException;

class InventoryService
{
    public function available(Product $product): int
    {
        return max(0, (int) $product->inventory - (int) $product->reserved);
    }

    /**
     * @param  Collection<int, array{product: Product, quantity: int, variant_id?: int|null}>  $items
     */
    public function reserveForOrder(Order $order, Collection $items, int $minutes): void
    {
        $expiresAt = Carbon::now()->addMinutes($minutes);

        foreach ($items as $item) {
            /** @var Product $product */
            $product = $item['product']->fresh();
            $quantity = (int) $item['quantity'];

            if ($this->available($product) < $quantity) {
                throw new RuntimeException("Insufficient inventory for {$product->title}.");
            }

            $product->increment('reserved', $quantity);

            InventoryReservation::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_variant_id' => $item['variant_id'] ?? null,
                'quantity' => $quantity,
                'status' => InventoryReservation::STATUS_RESERVED,
                'expires_at' => $expiresAt,
            ]);
        }
    }

    public function commitForOrder(Order $order): void
    {
        $reservations = InventoryReservation::query()
            ->where('order_id', $order->id)
            ->where('status', InventoryReservation::STATUS_RESERVED)
            ->lockForUpdate()
            ->get();

        foreach ($reservations as $reservation) {
            $product = Product::query()->lockForUpdate()->find($reservation->product_id);

            if (! $product) {
                continue;
            }

            $product->decrement('inventory', $reservation->quantity);
            $product->decrement('reserved', min($product->reserved, $reservation->quantity));
            $reservation->update(['status' => InventoryReservation::STATUS_COMMITTED]);
        }
    }

    public function releaseForOrder(Order $order): void
    {
        $reservations = InventoryReservation::query()
            ->where('order_id', $order->id)
            ->where('status', InventoryReservation::STATUS_RESERVED)
            ->lockForUpdate()
            ->get();

        foreach ($reservations as $reservation) {
            $product = Product::query()->lockForUpdate()->find($reservation->product_id);

            if ($product) {
                $product->decrement('reserved', min($product->reserved, $reservation->quantity));
            }

            $reservation->update(['status' => InventoryReservation::STATUS_RELEASED]);
        }
    }

    public function releaseExpired(): int
    {
        $expiredOrders = InventoryReservation::query()
            ->where('status', InventoryReservation::STATUS_RESERVED)
            ->where('expires_at', '<=', now())
            ->pluck('order_id')
            ->unique();

        $count = 0;

        foreach ($expiredOrders as $orderId) {
            $order = Order::query()->find($orderId);

            if (! $order) {
                continue;
            }

            if ($order->status === \App\Constants\OrderConstants::PENDING_PAYMENT) {
                $this->releaseForOrder($order);
                $order->update(['status' => \App\Constants\OrderConstants::CANCELLED]);
                $order->payments()
                    ->where('status', \App\Models\Payment::STATUS_PENDING)
                    ->update(['status' => \App\Models\Payment::STATUS_CANCELLED]);
                $count++;
            }
        }

        return $count;
    }

    public function lowStockCount(int $threshold): int
    {
        return Product::query()
            ->whereRaw('(inventory - reserved) <= ?', [$threshold])
            ->count();
    }
}
