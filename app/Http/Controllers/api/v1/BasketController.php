<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Basket\BasketBuyRequest;
use App\Http\Requests\Basket\BasketDeleteRequest;
use App\Http\Requests\Basket\BasketRequest;
use App\Http\Resources\Basket\BasketResource;
use App\Models\Basket;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CheckoutService;
use App\Services\InventoryService;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BasketController extends Controller
{
    use BaseApiResponse;

    public function __construct(
        private readonly CheckoutService $checkoutService,
        private readonly InventoryService $inventoryService,
    ) {
    }

    public function index(): JsonResponse
    {
        $baskets = auth()->user()->baskets()
            ->where('status', 'created')
            ->with(['product.category', 'variant'])
            ->get();

        return $this->success(BasketResource::collection($baskets), 'success', 'Basket retrieved successfully.');
    }

    public function add(BasketRequest $request): JsonResponse
    {
        $userId = auth()->id();
        $product = Product::query()->findOrFail($request->validated('product'));
        $variantId = $request->validated('product_variant_id');
        $count = (int) $request->validated('count');

        if ($variantId) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->whereKey($variantId)
                ->firstOrFail();

            if ($variant->inventory < $count) {
                return $this->failed(null, 'Inventory', 'Insufficient variant inventory.', 422);
            }
        } elseif ($this->inventoryService->available($product) < $count) {
            return $this->failed(null, 'Inventory', 'Insufficient inventory for this product.', 422);
        }

        $existingBasket = Basket::query()
            ->where('status', 'created')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($existingBasket) {
            $newCount = $existingBasket->count + $count;

            if ($variantId) {
                if ($variant->inventory < $newCount) {
                    return $this->failed(null, 'Inventory', 'Insufficient variant inventory.', 422);
                }
            } elseif ($this->inventoryService->available($product) < $newCount) {
                return $this->failed(null, 'Inventory', 'Insufficient inventory for this product.', 422);
            }

            $existingBasket->count = $newCount;
            $existingBasket->save();
        } else {
            Basket::query()->create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'product_variant_id' => $variantId,
                'count' => $count,
            ]);
        }

        auth()->user()->notifications()->create([
            'title' => 'Product added to the basket',
            'description' => 'Product added to the basket successfully',
        ]);

        return $this->success(null, 'success', 'Product added to the basket successfully.');
    }

    public function delete(BasketDeleteRequest $request): JsonResponse
    {
        $basketItem = Basket::query()
            ->where('id', $request->validated('product'))
            ->where('user_id', auth()->id())
            ->first();

        if ($basketItem) {
            $basketItem->delete();

            return $this->success(null, 'success', 'Item removed from the basket.');
        }

        return $this->failed(null, 'Not found', 'Basket item not found or you do not have permission to delete it.', 404);
    }

    public function buy(BasketBuyRequest $request): JsonResponse
    {
        try {
            $result = $this->checkoutService->checkout(
                auth()->user(),
                (int) $request->validated('shipping_type'),
                (int) $request->validated('address_id'),
                $request->validated('coupon_code'),
            );

            $order = $result['order'];
            $payment = $result['payment'];

            return $this->success([
                'code' => $order->code,
                'status' => $order->status,
                'total_amount' => $order->total_amount,
                'discount_amount' => $order->discount_amount,
                'payment' => [
                    'reference' => $payment->reference,
                    'driver' => $payment->driver,
                    'status' => $payment->status,
                    'payment_url' => $payment->payload['payment_url'] ?? null,
                ],
            ], 'Success', 'Order created. Complete the demo payment to finalize.');
        } catch (ValidationException $exception) {
            return $this->failed($exception->errors(), 'Validation', 'Invalid checkout data.', 422);
        } catch (RuntimeException $exception) {
            return $this->failed(null, 'Empty', $exception->getMessage(), 422);
        }
    }
}
