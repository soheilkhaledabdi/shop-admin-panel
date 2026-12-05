<?php

namespace App\Http\Resources\Product;

use App\Models\LikeProducts;
use App\Models\ProductRate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Auth;

class ProductCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        $userId = Auth::id();

        return $this->collection->map(function ($product) use ($userId) {
            $likes = LikeProducts::query()->where('product_id', $product->id)->count();
            $isLike = $userId
                ? LikeProducts::query()
                    ->where('product_id', $product->id)
                    ->where('user_id', $userId)
                    ->exists()
                : false;
            $rate = (float) (ProductRate::query()->where('product_id', $product->id)->avg('rate') ?? 0);

            return [
                'id' => $product->id,
                'title' => $product->title,
                'description' => $product->description,
                'price' => $product->price,
                'image' => $product->image,
                'likes' => $likes,
                'isLike' => $isLike,
                'rate' => round($rate, 1),
            ];
        })->values()->all();
    }
}
