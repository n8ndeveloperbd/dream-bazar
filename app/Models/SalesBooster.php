<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesBooster extends Model
{
    protected $fillable = ['type', 'title', 'product_id', 'offer_price', 'min_order_amount', 'starts_at', 'ends_at', 'is_active'];

    protected $casts = ['offer_price' => 'integer', 'min_order_amount' => 'integer', 'starts_at' => 'date', 'ends_at' => 'date', 'is_active' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
