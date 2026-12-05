<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Basket\BasketBuyRequest;
use App\Http\Requests\Basket\BasketDeleteRequest;
use App\Http\Requests\Basket\BasketRequest;
use App\Http\Resources\Basket\BasketResource;
use App\Models\Basket;
use App\Models\Product;
use App\Services\CheckoutService;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BasketController extends Controller
{
    use BaseApiResponse;

    public function __construct(private readonly CheckoutService $checkoutService)
    {
    }

    public function index(): JsonResponse
    {
        $baskets = auth()->user()->baskets()
            ->where('status', 'created')
            ->with('product.category')
            ->get();

        return $this->success(BasketResource::collection($baskets), 'success', 'Basket retrieved successfully.');
    }

    public function add(BasketRequest $request): JsonResponse
    {
        $userId = auth()->id();
        $product = Product::query()->findOrFail($request->validated('product'));

        if ($product->inventory < $request->validated('count')) {
            return $this->failed(null, 'Inventory', 'Insufficient inventory for this product.', 422);
        }

        $existingBasket = Basket::query()
            ->where('status', 'created')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existingBasket) {
            $newCount = $existingBasket->count + $request->validated('count');

            if ($product->inventory < $newCount) {
                return $this->failed(null, 'Inventory', 'Insufficient inventory for this product.', 422);
            }

            $existingBasket->count = $newCount;
            $existingBasket->save();
        } else {
            Basket::query()->create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'count' => $request->validated('count'),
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
            $order = $this->checkoutService->checkout(
                auth()->user(),
                (int) $request->validated('shipping_type'),
                (int) $request->validated('address_id'),
            );

            return $this->success([
                'code' => $order->code,
                'status' => $order->status,
            ], 'Success', 'Your purchase was successful');
        } catch (ValidationException $exception) {
            return $this->failed($exception->errors(), 'Validation', 'Invalid checkout data.', 422);
        } catch (RuntimeException $exception) {
            return $this->failed(null, 'Empty', $exception->getMessage(), 422);
        }
    }
}
