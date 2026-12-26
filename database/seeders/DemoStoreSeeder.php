<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Support\DemoCatalog;
use Illuminate\Database\Seeder;

class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        $categoryMap = [];

        foreach (DemoCatalog::categories() as $index => $cat) {
            $record = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name_bn' => $cat['name_bn'],
                    'name_en' => $cat['name_en'],
                    'icon' => $cat['icon'],
                    'image_path' => $cat['image'],
                    'sort_order' => $index + 1,
                    'is_featured' => $cat['featured'],
                    'is_active' => true,
                ]
            );
            $categoryMap[$cat['slug']] = $record->id;
        }

        foreach (DemoCatalog::products() as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryMap[$item['category']] ?? reset($categoryMap),
                    'sku' => $item['sku'],
                    'name_bn' => $item['name_bn'],
                    'name_en' => $item['name_en'],
                    'short_description_bn' => $item['short_bn'],
                    'short_description_en' => $item['short_en'],
                    'description_bn' => $item['description_bn'],
                    'description_en' => $item['description_en'],
                    'specifications' => $item['specs'],
                    'price' => $item['price'],
                    'old_price' => $item['old_price'],
                    'sold_count' => $item['sold'],
                    'stock_quantity' => $item['stock'],
                    'rating_average' => $item['rating'],
                    'reviews_count' => $item['reviews_count'],
                    'primary_image' => $item['image'],
                    'gallery_images' => $item['gallery'],
                    'collections' => $item['collections'],
                    'is_active' => true,
                ]
            );
        }

        // Seed the 3 redesigned WebP hero banners into DB so Admin -> Marketing -> Banners manages the homepage live
        foreach (DemoCatalog::heroSlides() as $index => $slide) {
            Banner::updateOrCreate(
                ['desktop_image' => $slide['image']],
                [
                    'title' => $slide['title_bn'],
                    'subtitle' => $slide['subtitle_bn'],
                    'mobile_image' => $slide['mobile_image'] ?? $slide['image'],
                    'target_url' => $slide['url'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
