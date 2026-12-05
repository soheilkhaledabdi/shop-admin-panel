<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'rate',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
