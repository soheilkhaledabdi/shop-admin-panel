<x-mail::message>
# Order {{ $order->code }}

Status: **{{ $order->status }}**

Total: **{{ number_format($order->total_amount) }}**

Thanks for shopping with us.
</x-mail::message>
