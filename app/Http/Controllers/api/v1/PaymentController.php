<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class PaymentController extends Controller
{
    use BaseApiResponse;

    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function demo(string $reference, Request $request): JsonResponse
    {
        $payment = Payment::query()->where('reference', $reference)->with('order')->first();

        if (! $payment) {
            return $this->failed(null, 'Not found', 'Payment reference not found.', 404);
        }

        $action = $request->query('action', 'info');

        if ($action === 'pay') {
            try {
                $updated = $this->paymentService->complete($reference, [
                    'status' => 'OK',
                    'type' => 'checkout.session.completed',
                ]);

                return $this->success([
                    'reference' => $updated->reference,
                    'status' => $updated->status,
                    'order_code' => $updated->order?->code,
                    'driver' => $updated->driver,
                ], 'Paid', 'Demo payment completed successfully.');
            } catch (RuntimeException $exception) {
                return $this->failed(null, 'Error', $exception->getMessage(), 422);
            }
        }

        if ($action === 'fail') {
            $updated = $this->paymentService->complete($reference, [
                'status' => 'NOK',
                'type' => 'checkout.session.expired',
            ]);

            return $this->success([
                'reference' => $updated->reference,
                'status' => $updated->status,
                'order_code' => $updated->order?->code,
            ], 'Failed', 'Demo payment marked as failed.');
        }

        return $this->success([
            'reference' => $payment->reference,
            'driver' => $payment->driver,
            'amount' => $payment->amount,
            'status' => $payment->status,
            'order_code' => $payment->order?->code,
            'actions' => [
                'pay' => url("/api/v1/payments/{$reference}/demo?action=pay"),
                'fail' => url("/api/v1/payments/{$reference}/demo?action=fail"),
            ],
        ], 'Demo', 'Open pay or fail action to complete the demo gateway flow.');
    }

    public function zarinpalCallback(Request $request): JsonResponse
    {
        $reference = $request->input('Authority', $request->input('reference'));

        try {
            $payment = $this->paymentService->complete((string) $reference, [
                'status' => $request->input('Status', 'OK'),
                'Authority' => $reference,
            ]);

            return $this->success([
                'reference' => $payment->reference,
                'status' => $payment->status,
                'order_code' => $payment->order?->code,
            ], 'Callback', 'Zarinpal demo callback processed.');
        } catch (RuntimeException $exception) {
            return $this->failed(null, 'Error', $exception->getMessage(), 422);
        }
    }

    public function stripeWebhook(Request $request): JsonResponse
    {
        $reference = $request->input('data.object.id', $request->input('reference'));

        try {
            $payment = $this->paymentService->complete((string) $reference, [
                'type' => $request->input('type', 'checkout.session.completed'),
                'data' => $request->input('data', []),
            ]);

            return $this->success([
                'reference' => $payment->reference,
                'status' => $payment->status,
                'order_code' => $payment->order?->code,
            ], 'Webhook', 'Stripe demo webhook processed.');
        } catch (RuntimeException $exception) {
            return $this->failed(null, 'Error', $exception->getMessage(), 422);
        }
    }
}
