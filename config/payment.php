<?php

return [
    'driver' => env('PAYMENT_DRIVER', 'zarinpal_demo'),

    'reservation_minutes' => (int) env('INVENTORY_RESERVATION_MINUTES', 15),

    'low_stock_threshold' => (int) env('LOW_STOCK_THRESHOLD', 5),

    'drivers' => [
        'zarinpal_demo' => App\Payments\DemoZarinpalGateway::class,
        'stripe_demo' => App\Payments\DemoStripeGateway::class,
    ],
];
