<?php

namespace App\Services;

use App\Models\HomepageSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HomepageSectionService
{
    public const CACHE_KEY = 'dreambazar.homepage_sections';

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function seedDefaultsIfEmpty(): void
    {
        if (HomepageSection::count() > 0) {
            return;
        }

        $defaults = [
            [
                'key' => 'trending',
                'type' => 'carousel',
                'collection_key' => 'trending',
                'badge_bn' => 'সবার পছন্দের',
                'badge_en' => 'HOT RIGHT NOW',
                'title_bn' => 'ট্রেন্ডিং প্রোডাক্ট',
                'title_en' => 'Trending Products',
                'subtitle_bn' => 'এই সপ্তাহে গ্রাহকদের সবচেয়ে বেশি অর্ডার করা পণ্যগুলো',
                'subtitle_en' => 'Most ordered picks across Bangladesh this week',
                'view_all_url' => '/products?collection=trending',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'key' => 'viral',
                'type' => 'carousel',
                'collection_key' => 'viral',
                'badge_bn' => 'সোশ্যাল মিডিয়া হিট',
                'badge_en' => 'SOCIAL FAVORITES',
                'title_bn' => 'ভাইরাল প্রোডাক্ট',
                'title_en' => 'Viral Products',
                'subtitle_bn' => 'বর্তমানে সবচেয়ে আলোচিত ও ভাইরাল কালেকশন',
                'subtitle_en' => 'Trending gadgets and lifestyle essentials everyone is talking about',
                'view_all_url' => '/products?collection=viral',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'key' => 'new',
                'type' => 'carousel',
                'collection_key' => 'new',
                'badge_bn' => 'সদ্য যুক্ত হয়েছে',
                'badge_en' => 'JUST ARRIVED',
                'title_bn' => 'নতুন কালেকশন',
                'title_en' => 'New Collection',
                'subtitle_bn' => 'নতুন ডিজাইন ও সেরা মানের লেটেস্ট প্রোডাক্ট',
                'subtitle_en' => 'Fresh arrivals handpicked for quality and value',
                'view_all_url' => '/products?collection=new',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'key' => 'popular',
                'type' => 'carousel',
                'collection_key' => 'popular',
                'badge_bn' => 'সর্বাধিক বিক্রিত',
                'badge_en' => 'BEST SELLERS',
                'title_bn' => 'জনপ্রিয় পণ্য',
                'title_en' => 'Popular Products',
                'subtitle_bn' => 'সর্বোচ্চ রেটিং ও গ্রাহকদের আস্থা অর্জন করা পণ্যসমূহ',
                'subtitle_en' => 'Customer favorites with top reviews and fast delivery',
                'view_all_url' => '/products?collection=popular',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'key' => 'special',
                'type' => 'carousel',
                'collection_key' => 'special',
                'badge_bn' => 'বড় ছাড়',
                'badge_en' => 'BIG SAVINGS',
                'title_bn' => 'বিশেষ অফার',
                'title_en' => 'Special Offers',
                'subtitle_bn' => 'আকর্ষণীয় মূল্যছাড়ে সেরা সব ডিল — স্টক শেষ হওয়ার আগেই অর্ডার করুন',
                'subtitle_en' => 'Best discounts and combo deals updated regularly',
                'view_all_url' => '/products?collection=special',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $row) {
            HomepageSection::updateOrCreate(['key' => $row['key']], $row);
        }
        self::clearCache();
    }

    /**
     * @return Collection<int, HomepageSection>
     */
    public static function visible(bool $includeInactive = false): Collection
    {
        self::seedDefaultsIfEmpty();

        if ($includeInactive) {
            return HomepageSection::orderBy('sort_order')->orderBy('id')->get();
        }

        $rows = Cache::remember(self::CACHE_KEY, 300, function (): array {
            return HomepageSection::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (HomepageSection $s) => $s->attributesToArray())
                ->all();
        });

        if (! is_array($rows)) {
            self::clearCache();

            return HomepageSection::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        return collect($rows)->map(fn (array $row) => (new HomepageSection())->newFromBuilder($row));
    }
}
