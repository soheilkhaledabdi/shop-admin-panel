<?php

namespace App\Http\Controllers\api\v1;

use App\Constants\OrderConstants;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    use BaseApiResponse;

    public function index(): JsonResponse
    {
        try {
            $orders = $this->getOrdersByStatus();

            return $this->success($orders, 'Order', 'Order list completed');
        } catch (\Exception $e) {
            Log::error('Error retrieving orders: '.$e->getMessage());

            return $this->failed(null, 'Error', 'An error occurred while fetching orders.');
        }
    }

    public function show(string $code): JsonResponse
    {
        $order = auth()->user()->orders()
            ->where('code', $code)
            ->with(['products.product', 'products.variant', 'address', 'payments'])
            ->first();

        if (! $order) {
            return $this->failed(null, 'Not found', 'Order not found.', 404);
        }

        return $this->success($this->mapOrder($order), 'Order', 'Order details');
    }

    public function invoice(string $code): Response
    {
        $order = auth()->user()->orders()
            ->where('code', $code)
            ->with(['products.product', 'address', 'user', 'payments'])
            ->firstOrFail();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['order' => $order]);

            return $pdf->download("invoice-{$order->code}.pdf");
        }

        $html = view('pdf.invoice', ['order' => $order])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="invoice-'.$order->code.'.html"',
        ]);
    }

    protected function getOrdersByStatus()
    {
        return auth()->user()->orders()
            ->with('products.product', 'address', 'payments')
            ->latest()
            ->get()
            ->map(fn ($order) => $this->mapOrder($order));
    }

    protected function mapOrder(Order $order): array
    {
        $payment = $order->latestPayment();

        return [
            'code' => $order->code,
            'products' => $this->mapProducts($order->products),
            'shipping_type' => $this->convertShippingType($order->method),
            'status' => OrderConstants::getStatusFromString($order->status),
            'status_label' => $order->status,
            'total_amount' => $order->total_amount,
            'discount_amount' => $order->discount_amount,
            'coupon_code' => $order->coupon_code,
            'payment' => $payment ? [
                'reference' => $payment->reference,
                'driver' => $payment->driver,
                'status' => $payment->status,
                'payment_url' => $payment->payload['payment_url'] ?? null,
            ] : null,
            'address' => $this->mapAddress($order->address),
            'created_at' => $order->created_at,
        ];
    }

    protected function mapProducts($products)
    {
        return $products->map(function ($product) {
            return [
                'title' => $product?->product?->title,
                'variant' => $product?->variant?->name,
                'image' => $product?->product?->image,
                'price' => $product->price ?? $product?->product?->price,
                'count' => $product->count,
            ];
        });
    }

    protected function mapAddress($address)
    {
        if (! $address) {
            return null;
        }

        return [
            'address' => $address->address,
            'city' => $address->city,
            'county' => $address->county,
            'state' => $address->state,
        ];
    }

    protected function convertShippingType($type)
    {
        return match ($type) {
            'economy' => 0,
            'regular' => 1,
            'cargo' => 2,
            'express' => 3,
            default => 0,
        };
    }
}
