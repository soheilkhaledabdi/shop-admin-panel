<div>
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Users</span>
                <h3 class="card-title mb-0">{{ number_format($stats['users']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Products</span>
                <h3 class="card-title mb-0">{{ number_format($stats['products']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Orders</span>
                <h3 class="card-title mb-0">{{ number_format($stats['orders']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Revenue</span>
                <h3 class="card-title mb-0">${{ number_format($stats['revenue']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Pending payments</span>
                <h3 class="card-title mb-0">{{ number_format($stats['pending_payments']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card border-warning"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Low stock</span>
                <h3 class="card-title mb-0 text-warning">{{ number_format($stats['low_stock']) }}</h3>
            </div></div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card"><div class="card-body">
                <span class="fw-semibold d-block mb-1">Pending comments</span>
                <h3 class="card-title mb-0">{{ number_format($stats['pending_comments']) }}</h3>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h5 class="mb-0">Recent orders</h5></div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Customer</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->code }}</td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ $order->method }}</td>
                        <td><span class="badge bg-label-primary">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No orders yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
