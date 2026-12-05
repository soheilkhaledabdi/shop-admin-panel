<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\InventoryService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(InventoryService $inventoryService)
    {
        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        $revenue = Order::query()
            ->whereIn('status', ['success', 'active', 'created'])
            ->with('products')
            ->get()
            ->sum(function (Order $order) {
                return $order->products->sum(fn ($item) => ($item->price ?? 0) * $item->count);
            });

        $threshold = (int) config('payment.low_stock_threshold', 5);

        return view('livewire.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'products' => Product::query()->count(),
                'orders' => Order::query()->count(),
                'pending_comments' => Comment::query()->where('approved', false)->count(),
                'pending_payments' => Order::query()->where('status', 'pending_payment')->count(),
                'low_stock' => $inventoryService->lowStockCount($threshold),
                'revenue' => $revenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
