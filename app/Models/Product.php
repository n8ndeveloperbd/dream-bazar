<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'slug',
        'sku',
        'name_bn',
        'name_en',
        'short_description_bn',
        'short_description_en',
        'description_bn',
        'description_en',
        'specifications',
        'price',
        'old_price',
        'cost_price',
        'sold_count',
        'stock_quantity',
        'rating_average',
        'reviews_count',
        'primary_image',
        'gallery_images',
        'collections',
        'seo_title',
        'seo_description',
        'is_active',
        'is_featured',
        'is_bestseller',
    ];

    protected $casts = [
        'specifications' => 'array',
        'gallery_images' => 'array',
        'collections' => 'array',
        'price' => 'integer',
        'old_price' => 'integer',
        'cost_price' => 'integer',
        'sold_count' => 'integer',
        'stock_quantity' => 'integer',
        'rating_average' => 'float',
        'reviews_count' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
