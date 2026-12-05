<?php

namespace App\Services;

use App\Constants\OrderConstants;
use App\Contracts\PaymentGateway;
use App\Jobs\SendOrderPlacedNotification;
use App\Models\Basket;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\DTO\PaymentResult;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class PaymentService
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function initiate(Order $order, ?string $driver = null): Payment
    {
        $gateway = $this->resolveGateway($driver ?? config('payment.driver'));
        $session = $gateway->createPayment($order);

        return Payment::query()->create([
            'order_id' => $order->id,
            'driver' => $gateway->driverName(),
            'reference' => $session->reference,
            'amount' => $order->total_amount,
            'status' => Payment::STATUS_PENDING,
            'payload' => array_merge($session->payload, [
                'payment_url' => $session->paymentUrl,
            ]),
        ]);
    }

    public function complete(string $reference, array $payload = []): Payment
    {
        return DB::transaction(function () use ($reference, $payload) {
            $payment = Payment::query()
                ->where('reference', $reference)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw new RuntimeException('Payment not found.');
            }

            if ($payment->status === Payment::STATUS_PAID) {
                return $payment->load('order');
            }

            $gateway = $this->resolveGateway($payment->driver);
            $result = $gateway->verify($reference, $payload);

            return $this->applyResult($payment, $result);
        });
    }

    public function markPaidDemo(Order $order): Payment
    {
        $payment = $order->payments()->latest()->first();

        if (! $payment) {
            throw new RuntimeException('No payment found for this order.');
        }

        return $this->complete($payment->reference, [
            'status' => 'OK',
            'type' => 'checkout.session.completed',
        ]);
    }

    private function resolveGateway(string $driver): PaymentGateway
    {
        $map = config('payment.drivers', []);

        if (! isset($map[$driver])) {
            throw new InvalidArgumentException("Unsupported payment driver [{$driver}].");
        }

        return app($map[$driver]);
    }

    private function applyResult(Payment $payment, PaymentResult $result): Payment
    {
        $order = Order::query()->lockForUpdate()->findOrFail($payment->order_id);

        if (! $result->successful) {
            $payment->update([
                'status' => Payment::STATUS_FAILED,
                'payload' => array_merge($payment->payload ?? [], $result->payload),
            ]);
            $order->update(['status' => OrderConstants::FAILED]);
            $this->inventoryService->releaseForOrder($order);

            return $payment->fresh('order');
        }

        $this->inventoryService->commitForOrder($order);

        $payment->update([
            'status' => Payment::STATUS_PAID,
            'payload' => array_merge($payment->payload ?? [], $result->payload),
            'paid_at' => now(),
        ]);

        $order->update(['status' => OrderConstants::SUCCESS]);

        Basket::query()
            ->where('user_id', $order->user_id)
            ->where('status', 'pending_payment')
            ->update(['status' => 'paid']);

        $order->user?->notifications()->create([
            'title' => 'Payment successful',
            'description' => "Payment for order {$order->code} was completed.",
        ]);

        SendOrderPlacedNotification::dispatch($order->fresh(['user', 'products.product', 'address']));

        return $payment->fresh('order');
    }
}
