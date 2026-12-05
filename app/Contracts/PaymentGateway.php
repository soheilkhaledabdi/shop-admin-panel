<?php

namespace App\Contracts;

use App\Models\Order;
use App\Payments\DTO\PaymentResult;
use App\Payments\DTO\PaymentSession;

interface PaymentGateway
{
    public function driverName(): string;

    public function createPayment(Order $order): PaymentSession;

    public function verify(string $reference, array $payload = []): PaymentResult;
}
