<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Orders /</span> List</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Search by code or customer" wire:model.live.debounce.300ms="search">
            </div>
            <div class="col-md-3">
                <select class="form-select" wire:model.live="status">
                    <option value="">All statuses</option>
                    @foreach($statuses as $item)
                        <option value="{{ $item }}">{{ $item }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    @php $payment = $order->payments->first(); @endphp
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a></td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ number_format($order->total_amount) }}</td>
                        <td>
                            @if($payment)
                                <div>{{ $payment->driver }}</div>
                                <small class="text-muted">{{ $payment->reference }}</small>
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="badge bg-label-info">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at?->format('Y-m-d') }}</td>
                        <td class="d-flex gap-1">
                            <select class="form-select form-select-sm" wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                                @foreach($statuses as $item)
                                    <option value="{{ $item }}" @selected($order->status === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                            @if($order->status === 'pending_payment')
                                <button class="btn btn-sm btn-success" wire:click="markPaidDemo({{ $order->id }})">Pay demo</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $orders->links() }}</div>
    </div>
</div>
