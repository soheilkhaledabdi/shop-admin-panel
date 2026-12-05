<?php

namespace App\Livewire\Orders;

use App\Constants\OrderConstants;
use App\Models\Order;
use App\Services\InventoryService;
use App\Services\PaymentService;
use Livewire\Component;
use RuntimeException;

class Show extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order->load(['user', 'address', 'products.product', 'products.variant', 'payments']);
    }

    public function render()
    {
        return view('livewire.orders.show', [
            'statuses' => OrderConstants::all(),
            'payment' => $this->order->latestPayment(),
        ]);
    }

    public function updateStatus(string $status): void
    {
        if (! in_array($status, OrderConstants::all(), true)) {
            return;
        }

        $this->order->update(['status' => $status]);
        $this->order->refresh();
    }

    public function markPaidDemo(PaymentService $paymentService): void
    {
        try {
            $paymentService->markPaidDemo($this->order->fresh());
            $this->order->refresh()->load(['payments', 'products.product']);
            session()->flash('success', 'Order marked as paid (demo).');
        } catch (RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
        }
    }

    public function cancelOrder(InventoryService $inventoryService): void
    {
        if ($this->order->status === OrderConstants::CANCELLED) {
            return;
        }

        if ($this->order->status === OrderConstants::PENDING_PAYMENT) {
            $inventoryService->releaseForOrder($this->order);
        }

        $this->order->update(['status' => OrderConstants::CANCELLED]);
        $this->order->payments()
            ->where('status', 'pending')
            ->update(['status' => 'cancelled']);
        $this->order->refresh();
        session()->flash('success', 'Order cancelled.');
    }
}
