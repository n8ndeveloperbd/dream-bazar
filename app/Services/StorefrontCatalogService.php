<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Category;
use App\Models\PopupOffer;
use App\Models\Product;
use App\Models\Review;
use App\Support\DemoCatalog;
use Illuminate\Support\Collection;

class StorefrontCatalogService
{
    /**
     * Format an Eloquent Product model to the shared storefront array contract.
     *
     * @return array<string, mixed>
     */
    public static function formatProduct(Product $product): array
    {
        $price = (int) $product->price;
        $oldPrice = (int) ($product->old_price ?? 0);
        $gallery = is_array($product->gallery_images) && ! empty($product->gallery_images)
            ? $product->gallery_images
            : [$product->primary_image];

        return [
            'id' => (int) $product->id,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'name_bn' => $product->name_bn,
            'name_en' => $product->name_en,
            'category' => $product->category?->slug ?? 'electronics',
            'category_id' => $product->category_id,
            'brand' => $product->brand?->name,
            'price' => $price,
            'old_price' => $oldPrice,
            'discount_percent' => PricingService::discountPercent($price, $oldPrice),
            'savings' => max(0, $oldPrice - $price),
            'sold' => (int) $product->sold_count,
            'stock' => (int) $product->stock_quantity,
            'in_stock' => (int) $product->stock_quantity > 0,
            'rating' => (float) $product->rating_average,
            'reviews_count' => (int) $product->reviews_count,
            'image' => $product->primary_image ?: 'images/prod-earbuds.jpg',
            'gallery' => $gallery,
            'collections' => is_array($product->collections) ? $product->collections : [],
            'short_bn' => $product->short_description_bn ?? '',
            'short_en' => $product->short_description_en ?? '',
            'description_bn' => $product->description_bn ?? '',
            'description_en' => $product->description_en ?? '',
            'specs' => is_array($product->specifications) ? $product->specifications : [],
            'created_at' => $product->created_at?->timestamp ?? 0,
            'is_featured' => (bool) $product->is_featured,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function categories(): array
    {
        return Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Category $cat) => [
                'id' => $cat->id,
                'slug' => $cat->slug,
                'name_bn' => $cat->name_bn,
                'name_en' => $cat->name_en,
                'icon' => $cat->icon ?? 'layers',
                'image' => $cat->image_path ?: 'images/prod-earbuds.jpg',
                'product_count' => (int) $cat->products_count,
                'featured' => (bool) $cat->is_featured,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function heroSlides(): array
    {
        $banners = Banner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($banners->isEmpty()) {
            return DemoCatalog::heroSlides();
        }

        return $banners->map(function (Banner $b, int $idx) {
            $isLight = str_contains(strtolower($b->desktop_image), 'home-lifestyle');

            return [
                'id' => $b->id,
                'theme' => $isLight ? 'light' : 'dark',
                'title_bn' => $b->title,
                'title_en' => $b->title,
                'subtitle_bn' => $b->subtitle ?? 'সারা বাংলাদেশে ক্যাশ অন ডেলিভারি সুবিধা।',
                'subtitle_en' => $b->subtitle ?? 'Nationwide Cash on Delivery available across Bangladesh.',
                'cta_bn' => $idx === 1 ? 'কালেকশন দেখুন' : ($idx === 2 ? 'অফারগুলো দেখুন' : 'এখনই কিনুন'),
                'cta_en' => $idx === 1 ? 'Explore Collection' : ($idx === 2 ? 'View Offers' : 'Shop Now'),
                'url' => $b->target_url ?: '/products',
                'image' => $b->desktop_image,
                'mobile_image' => $b->mobile_image ?: $b->desktop_image,
                'overlay' => $isLight
                    ? 'from-[#f4f1ea]/92 via-[#f4f1ea]/72 to-transparent'
                    : 'from-[#0b2a1e]/90 via-[#164B35]/55 to-transparent',
                'cta_class' => $isLight
                    ? 'bg-[#164B35] hover:bg-[#103A2A] text-white'
                    : 'bg-[#F58232] hover:bg-[#DE6F22] text-white',
            ];
        })->all();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function activeProducts(): Collection
    {
        return Product::query()
            ->with(['category:id,slug,name_bn,name_en', 'brand:id,name'])
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map(fn (Product $p) => self::formatProduct($p));
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function collection(string $collectionName, int $limit = 8): Collection
    {
        return self::activeProducts()
            ->filter(fn (array $p) => in_array($collectionName, $p['collections'], true))
            ->take($limit)
            ->values();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        $product = Product::query()
            ->with(['category:id,slug,name_bn,name_en', 'brand:id,name'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        return $product ? self::formatProduct($product) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        $product = Product::query()
            ->with(['category:id,slug,name_bn,name_en', 'brand:id,name'])
            ->whereKey($id)
            ->where('is_active', true)
            ->first();

        return $product ? self::formatProduct($product) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function categoryBySlug(string $slug): ?array
    {
        return collect(self::categories())->firstWhere('slug', $slug);
    }

    /**
     * Only approved DB reviews are shown on the public storefront.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function reviewsForProduct(int $productId): array
    {
        return Review::query()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->latest()
            ->get()
            ->map(fn (Review $r) => [
                'name' => $r->customer_name,
                'location' => $r->customer_location ?? 'Bangladesh',
                'rating' => (int) $r->rating,
                'date' => $r->created_at?->diffForHumans() ?? '',
                'comment' => $r->comment,
                'verified' => (bool) $r->is_verified,
            ])
            ->all();
    }

    public static function activePopupOffer(): ?PopupOffer
    {
        return PopupOffer::query()->where('is_active', true)->latest()->first();
    }
}
