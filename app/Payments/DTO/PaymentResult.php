<?php

namespace App\Payments\DTO;

class PaymentResult
{
    public function __construct(
        public readonly bool $successful,
        public readonly string $reference,
        public readonly array $payload = [],
        public readonly ?string $message = null,
    ) {
    }
}
