<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, function () {
            $driver = config('payment.driver', 'zarinpal_demo');
            $map = config('payment.drivers', []);

            if (! isset($map[$driver])) {
                throw new InvalidArgumentException("Unsupported payment driver [{$driver}].");
            }

            return $this->app->make($map[$driver]);
        });
    }

    public function boot(): void
    {
        Gate::policy(Order::class, OrderPolicy::class);
    }
}
