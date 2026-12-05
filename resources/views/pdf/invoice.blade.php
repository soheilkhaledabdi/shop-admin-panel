<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .muted { color: #666; }
    </style>
</head>
<body>
    <h1>Invoice #{{ $order->code }}</h1>
    <p class="muted">Date: {{ $order->created_at }}</p>
    <p>Customer: {{ $order->user?->name }} ({{ $order->user?->email }})</p>
    <p>Status: {{ $order->status }} · Shipping: {{ $order->method }}</p>
    @if($order->address)
        <p>Address: {{ $order->address->address }}, {{ $order->address->city }}, {{ $order->address->state }}</p>
    @endif

    <table>
        <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        </thead>
        <tbody>
        @foreach($order->products as $item)
            <tr>
                <td>{{ $item->product?->title }}</td>
                <td>{{ $item->count }}</td>
                <td>{{ number_format($item->price) }}</td>
                <td>{{ number_format($item->price * $item->count) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p style="margin-top: 16px;">Discount: {{ number_format($order->discount_amount) }}</p>
    <p><strong>Grand total: {{ number_format($order->total_amount) }}</strong></p>
</body>
</html>
