<?php

namespace App\Livewire\Orders;

use App\Constants\OrderConstants;
use App\Models\Order;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $orders = Order::query()
            ->with(['user', 'address', 'products.product'])
            ->when($this->search !== '', function ($query) {
                $query->where('code', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
            })
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->latest()
            ->paginate(10);

        return view('livewire.orders.all', [
            'orders' => $orders,
            'statuses' => [
                OrderConstants::ACTIVE,
                OrderConstants::CREATED,
                OrderConstants::SUCCESS,
                OrderConstants::FAILED,
                OrderConstants::CANCELLED,
            ],
        ]);
    }

    public function updateStatus(int $orderId, string $status): void
    {
        $allowed = [
            OrderConstants::ACTIVE,
            OrderConstants::CREATED,
            OrderConstants::SUCCESS,
            OrderConstants::FAILED,
            OrderConstants::CANCELLED,
        ];

        if (! in_array($status, $allowed, true)) {
            return;
        }

        Order::query()->whereKey($orderId)->update(['status' => $status]);
        $this->dispatch('order-updated');
    }

    #[On('refresh-orders')]
    public function refreshOrders(): void
    {
        $this->resetPage();
    }
}
