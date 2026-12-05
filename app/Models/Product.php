<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'price',
        'image',
        'inventory',
        'reserved',
        'view_count',
        'category_id',
        'is_flash_sale',
        'flash_sale_starts_at',
        'flash_sale_ends_at',
        'flash_sale_price',
    ];

    protected $casts = [
        'is_flash_sale' => 'boolean',
        'flash_sale_starts_at' => 'datetime',
        'flash_sale_ends_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(ProductGallery::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function availableInventory(): int
    {
        return max(0, (int) $this->inventory - (int) $this->reserved);
    }

    public function isFlashSaleActive(): bool
    {
        if (! $this->is_flash_sale || ! $this->flash_sale_price) {
            return false;
        }

        $now = now();

        if ($this->flash_sale_starts_at && $this->flash_sale_starts_at->isFuture()) {
            return false;
        }

        if ($this->flash_sale_ends_at && $this->flash_sale_ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function currentPrice(): int
    {
        return $this->isFlashSaleActive() ? (int) $this->flash_sale_price : (int) $this->price;
    }
}
