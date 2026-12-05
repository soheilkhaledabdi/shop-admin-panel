<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchRequest;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Profile\AddressResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\LikeProducts;
use App\Models\Product;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\Paginator;
use Throwable;

class HomeController extends Controller
{
    use BaseApiResponse;

    public function index(): JsonResponse
    {
        try {
            $banners = Banner::query()
                ->where('is_enable', true)
                ->where(function ($query) {
                    $query->whereNull('expired_at')->orWhere('expired_at', '>', now());
                })
                ->select('id', 'banner', 'alt', 'link')
                ->get();

            $products = Product::query()
                ->select('id', 'title', 'description', 'price', 'image', 'is_flash_sale', 'flash_sale_price', 'flash_sale_ends_at')
                ->latest()
                ->limit(20)
                ->get();

            foreach ($products as $product) {
                $product->likes = $this->calculateLikesForProduct($product->id);
                $product->isLike = $this->isProductLiked($product->id);
                $product->rate = $this->calculateRateForProduct($product->id);
                $product->current_price = $product->currentPrice();
            }

            $flashSaleProducts = Product::query()
                ->where('is_flash_sale', true)
                ->whereNotNull('flash_sale_price')
                ->where(function ($query) {
                    $query->whereNull('flash_sale_starts_at')->orWhere('flash_sale_starts_at', '<=', now());
                })
                ->where(function ($query) {
                    $query->whereNull('flash_sale_ends_at')->orWhere('flash_sale_ends_at', '>', now());
                })
                ->get();

            $flashExpiresAt = $flashSaleProducts
                ->pluck('flash_sale_ends_at')
                ->filter()
                ->sort()
                ->first();

            $categories = Category::query()->select('id', 'name', 'parent', 'icon')->get();
            $address = auth()->user()->address()->first()
                ? new AddressResource(auth()->user()->address()->first())
                : null;

            return $this->success([
                'banners' => $banners,
                'categories' => $categories,
                'newest_product' => $products,
                'address' => $address,
                'flash_sale' => [
                    'expired_at' => $flashExpiresAt,
                    'products' => $flashSaleProducts,
                ],
                'most_sale' => $products,
            ]);
        } catch (Throwable $exception) {
            return $this->failed($exception->getMessage(), 'Error', 'Error from server');
        }
    }

    public function filter(): JsonResponse
    {
        try {
            return $this->success([
                'min_price' => Product::query()->min('price'),
                'max_price' => Product::query()->max('price'),
                'categories' => Category::query()->select('id', 'name', 'parent', 'icon')->get(),
            ]);
        } catch (\Exception $exception) {
            return $this->failed($exception->getMessage(), 'Error', 'Error from server');
        }
    }

    public function search(SearchRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $productsQuery = Product::query();

        if (! empty($validatedData['q'])) {
            $term = $validatedData['q'];
            $productsQuery->where(function ($query) use ($term) {
                $query->where('title', 'like', '%'.$term.'%')
                    ->orWhere('description', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('categories_id')) {
            $productsQuery->whereIn('category_id', explode(',', $validatedData['categories_id']));
        }

        if ($request->filled('min_price')) {
            $productsQuery->where('price', '>=', $validatedData['min_price']);
        }

        if ($request->filled('max_price')) {
            $productsQuery->where('price', '<=', $validatedData['max_price']);
        }

        if ($request->filled('sort')) {
            match ((string) $validatedData['sort']) {
                '0' => $productsQuery->orderBy('created_at', 'asc'),
                '1' => $productsQuery->orderBy('created_at', 'desc'),
                '2' => $productsQuery->orderBy('price', 'desc'),
                '3' => $productsQuery->orderBy('price', 'asc'),
                '4' => $productsQuery->orderBy('view_count', 'desc'),
                '5' => $productsQuery->orderBy('view_count', 'asc'),
                default => null,
            };
        }

        $perPage = (int) $request->input('per_page', 15);
        $currentPage = (int) $request->input('page', 1);
        Paginator::currentPageResolver(fn () => $currentPage);
        $products = $productsQuery->paginate($perPage);

        return $this->success([
            'products' => new ProductCollection($products),
            'pagination' => [
                'page_number' => $products->currentPage(),
                'total_rows' => $products->total(),
                'total_pages' => $products->lastPage(),
                'has_previous_page' => $products->previousPageUrl() !== null,
                'has_next_page' => $products->nextPageUrl() !== null,
            ],
        ]);
    }

    private function calculateLikesForProduct($productId): int
    {
        return LikeProducts::query()->where('product_id', $productId)->count();
    }

    private function isProductLiked($productId): bool
    {
        return LikeProducts::query()->where('product_id', $productId)
            ->where('user_id', auth()->id())
            ->exists();
    }

    private function calculateRateForProduct($productId): float
    {
        return round((float) (\App\Models\ProductRate::query()->where('product_id', $productId)->avg('rate') ?? 0), 1);
    }
}
