<?php

namespace App\Livewire\Orders;

use App\Constants\OrderConstants;
use App\Models\Order;
use App\Services\PaymentService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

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
            ->with(['user', 'address', 'products.product', 'payments'])
            ->when($this->search !== '', function ($query) {
                $query->where(function ($inner) {
                    $inner->where('code', 'like', '%'.$this->search.'%')
                        ->orWhereHas('user', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
                });
            })
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->latest()
            ->paginate(10);

        return view('livewire.orders.all', [
            'orders' => $orders,
            'statuses' => OrderConstants::all(),
        ]);
    }

    public function updateStatus(int $orderId, string $status): void
    {
        if (! in_array($status, OrderConstants::all(), true)) {
            return;
        }

        Order::query()->whereKey($orderId)->update(['status' => $status]);
        $this->dispatch('order-updated');
    }

    public function markPaidDemo(int $orderId, PaymentService $paymentService): void
    {
        try {
            $order = Order::query()->findOrFail($orderId);
            $paymentService->markPaidDemo($order);
            session()->flash('success', "Order {$order->code} marked as paid.");
        } catch (RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
        }
    }

    #[On('refresh-orders')]
    public function refreshOrders(): void
    {
        $this->resetPage();
    }
}
