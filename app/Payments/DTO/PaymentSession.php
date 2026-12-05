<?php

namespace App\Payments\DTO;

class PaymentSession
{
    public function __construct(
        public readonly string $reference,
        public readonly string $paymentUrl,
        public readonly array $payload = [],
    ) {
    }
}
