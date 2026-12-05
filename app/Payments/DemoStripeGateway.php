<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\DTO\PaymentResult;
use App\Payments\DTO\PaymentSession;
use Illuminate\Support\Str;

class DemoStripeGateway implements PaymentGateway
{
    public function driverName(): string
    {
        return 'stripe_demo';
    }

    public function createPayment(Order $order): PaymentSession
    {
        $reference = 'cs_test_'.Str::lower(Str::random(24));

        return new PaymentSession(
            reference: $reference,
            paymentUrl: url('/api/v1/payments/'.$reference.'/demo?driver=stripe_demo'),
            payload: [
                'session_id' => $reference,
                'gateway' => 'stripe',
                'amount' => $order->total_amount,
                'currency' => 'usd',
            ],
        );
    }

    public function verify(string $reference, array $payload = []): PaymentResult
    {
        $payment = Payment::query()->where('reference', $reference)->first();

        if (! $payment) {
            return new PaymentResult(false, $reference, $payload, 'Payment not found.');
        }

        $event = $payload['type'] ?? 'checkout.session.completed';
        $success = in_array($event, ['checkout.session.completed', 'OK', 'success'], true);

        return new PaymentResult(
            successful: $success,
            reference: $reference,
            payload: array_merge($payment->payload ?? [], $payload, [
                'payment_intent' => $success ? 'pi_demo_'.Str::random(12) : null,
            ]),
            message: $success ? 'Stripe demo payment verified.' : 'Stripe demo payment failed.',
        );
    }
}
