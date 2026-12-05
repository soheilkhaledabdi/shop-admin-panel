<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\DTO\PaymentResult;
use App\Payments\DTO\PaymentSession;
use Illuminate\Support\Str;

class DemoZarinpalGateway implements PaymentGateway
{
    public function driverName(): string
    {
        return 'zarinpal_demo';
    }

    public function createPayment(Order $order): PaymentSession
    {
        $reference = 'zp_'.Str::lower(Str::random(24));

        return new PaymentSession(
            reference: $reference,
            paymentUrl: url('/api/v1/payments/'.$reference.'/demo?driver=zarinpal_demo'),
            payload: [
                'authority' => $reference,
                'gateway' => 'zarinpal',
                'amount' => $order->total_amount,
            ],
        );
    }

    public function verify(string $reference, array $payload = []): PaymentResult
    {
        $payment = Payment::query()->where('reference', $reference)->first();

        if (! $payment) {
            return new PaymentResult(false, $reference, $payload, 'Payment not found.');
        }

        $success = ($payload['status'] ?? 'OK') === 'OK';

        return new PaymentResult(
            successful: $success,
            reference: $reference,
            payload: array_merge($payment->payload ?? [], $payload, [
                'ref_id' => $success ? random_int(100000, 999999) : null,
            ]),
            message: $success ? 'Zarinpal demo payment verified.' : 'Zarinpal demo payment failed.',
        );
    }
}
