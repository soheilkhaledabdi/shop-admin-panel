<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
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

        return view('livewire.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'products' => Product::query()->count(),
                'orders' => Order::query()->count(),
                'pending_comments' => Comment::query()->where('approved', false)->count(),
                'revenue' => $revenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
