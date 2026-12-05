<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Order #{{ $order->code }}</h4>
        <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Items</h5></div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->products as $item)
                            <tr>
                                <td>{{ $item->product?->title }}</td>
                                <td>{{ $item->variant?->name ?? '—' }}</td>
                                <td>{{ $item->count }}</td>
                                <td>{{ number_format($item->price) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Timeline</h5></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">Created: {{ $order->created_at }}</li>
                        <li class="mb-2">Status: <span class="badge bg-label-primary">{{ $order->status }}</span></li>
                        <li class="mb-2">Shipping: {{ $order->method }}</li>
                        <li>Total: {{ number_format($order->total_amount) }} (discount {{ number_format($order->discount_amount) }})</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Customer</h5></div>
                <div class="card-body">
                    <p class="mb-1">{{ $order->user?->name }}</p>
                    <p class="mb-1">{{ $order->user?->email }}</p>
                    @if($order->address)
                        <p class="mb-0">{{ $order->address->address }}, {{ $order->address->city }}</p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Payment</h5></div>
                <div class="card-body">
                    @if($payment)
                        <p class="mb-1">Driver: {{ $payment->driver }}</p>
                        <p class="mb-1">Reference: {{ $payment->reference }}</p>
                        <p class="mb-3">Status: {{ $payment->status }}</p>
                        @if($payment->status === 'pending')
                            <button class="btn btn-success w-100 mb-2" wire:click="markPaidDemo">Mark paid (demo)</button>
                        @endif
                    @else
                        <p>No payment record.</p>
                    @endif
                    <button class="btn btn-outline-danger w-100" wire:click="cancelOrder" wire:confirm="Cancel this order?">Cancel order</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Update status</h5></div>
                <div class="card-body">
                    <select class="form-select" wire:change="updateStatus($event.target.value)">
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
