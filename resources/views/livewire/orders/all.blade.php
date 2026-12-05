<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Orders /</span> List</h4>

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
                    <th>Items</th>
                    <th>Shipping</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->code }}</td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ $order->products->count() }}</td>
                        <td>{{ $order->method }}</td>
                        <td><span class="badge bg-label-info">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at?->format('Y-m-d') }}</td>
                        <td>
                            <select class="form-select form-select-sm" wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                                @foreach($statuses as $item)
                                    <option value="{{ $item }}" @selected($order->status === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" class="small text-muted">
                            @foreach($order->products as $item)
                                {{ $item->product?->title }} x{{ $item->count }} (${{ $item->price ?? $item->product?->price }})
                                @if(! $loop->last) · @endif
                            @endforeach
                            @if($order->address)
                                — {{ $order->address->city }}, {{ $order->address->address }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $orders->links() }}
        </div>
    </div>
</div>
