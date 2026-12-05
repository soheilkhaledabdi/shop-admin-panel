<?php

namespace App\Http\Resources\Basket;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BasketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $category = $this->product?->category;

        return [
            'id' => $this->id,
            'product_id' => $this->product?->id,
            'title' => $this->product?->title,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'icon' => $category->icon,
                'parent' => $category->parent,
            ] : null,
            'description' => $this->product?->description,
            'price' => $this->product?->price,
            'image' => $this->product?->image
                ? asset('storage/'.$this->product->image)
                : null,
            'count' => $this->count,
        ];
    }
}
