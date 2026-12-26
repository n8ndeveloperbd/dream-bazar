<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Separated storefront demo catalog (Phase 01 frontend prototype).
 * Replace with Eloquent Category/Product/Order queries in Phase 02.
 */
class DemoCatalog
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function categories(): array
    {
        return [
            [
                'slug' => 'electronics',
                'name_bn' => 'ইলেকট্রনিক্স',
                'name_en' => 'Electronics',
                'icon' => 'smartphone',
                'image' => 'images/prod-earbuds.jpg',
                'product_count' => 3,
                'featured' => true,
            ],
            [
                'slug' => 'fashion',
                'name_bn' => 'ফ্যাশন',
                'name_en' => 'Fashion',
                'icon' => 'shirt',
                'image' => 'images/prod-panjabi.jpg',
                'product_count' => 3,
                'featured' => true,
            ],
            [
                'slug' => 'home-living',
                'name_bn' => 'হোম অ্যান্ড লিভিং',
                'name_en' => 'Home & Living',
                'icon' => 'lamp',
                'image' => 'images/prod-lamp.jpg',
                'product_count' => 1,
                'featured' => true,
            ],
            [
                'slug' => 'beauty-care',
                'name_bn' => 'বিউটি ও কেয়ার',
                'name_en' => 'Beauty & Personal Care',
                'icon' => 'sparkles',
                'image' => 'images/prod-skincare.jpg',
                'product_count' => 1,
                'featured' => true,
            ],
            [
                'slug' => 'kitchen-accessories',
                'name_bn' => 'কিচেন অ্যাক্সেসরিজ',
                'name_en' => 'Kitchen & Accessories',
                'icon' => 'utensils',
                'image' => 'images/prod-kettle.jpg',
                'product_count' => 2,
                'featured' => true,
            ],
            [
                'slug' => 'watches-jewelry',
                'name_bn' => 'ঘড়ি ও জুয়েলারি',
                'name_en' => 'Watches & Jewelry',
                'icon' => 'watch',
                'image' => 'images/prod-watch.jpg',
                'product_count' => 1,
                'featured' => true,
            ],
            [
                'slug' => 'bags-travel',
                'name_bn' => 'ব্যাগ ও ট্রাভেল',
                'name_en' => 'Bags & Travel',
                'icon' => 'briefcase',
                'image' => 'images/prod-backpack.jpg',
                'product_count' => 2,
                'featured' => true,
            ],
            [
                'slug' => 'combo-offers',
                'name_bn' => 'স্পেশাল কম্বো',
                'name_en' => 'Combo Offers',
                'icon' => 'gift',
                'image' => 'images/prod-wallet.jpg',
                'product_count' => 3,
                'featured' => true,
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function heroSlides(): array
    {
        return [
            [
                'id' => 1,
                'theme' => 'dark',
                'title_bn' => 'স্মার্ট লাইফের স্মার্ট সব গ্যাজেট!',
                'title_en' => 'Smart Gadgets for a Smarter Life!',
                'subtitle_bn' => 'আপনার পছন্দের টেক প্রোডাক্ট এখন হাতের নাগালে।',
                'subtitle_en' => 'Your favorite tech accessories and everyday gadgets right at your fingertips.',
                'cta_bn' => 'এখনই কিনুন',
                'cta_en' => 'Shop Now',
                'url' => '/products?category=electronics',
                'image' => 'images/banners/hero-smart-gadgets.webp',
                'mobile_image' => 'images/banners/hero-smart-gadgets-mobile.webp',
                'overlay' => 'from-[#0b2a1e]/90 via-[#164B35]/55 to-transparent',
                'cta_class' => 'bg-[#F58232] hover:bg-[#DE6F22] text-white',
            ],
            [
                'id' => 2,
                'theme' => 'light',
                'title_bn' => 'ঘর হোক আরও সুন্দর, জীবন হোক সহজ!',
                'title_en' => 'Make Every Home Beautiful & Effortless!',
                'subtitle_bn' => 'দৈনন্দিন জীবনের প্রয়োজনীয় সব পণ্য এক জায়গায়।',
                'subtitle_en' => 'Modern kitchen appliances, decor, and household essentials in one place.',
                'cta_bn' => 'কালেকশন দেখুন',
                'cta_en' => 'Explore Collection',
                'url' => '/products?category=home-living',
                'image' => 'images/banners/hero-home-lifestyle.webp',
                'mobile_image' => 'images/banners/hero-home-lifestyle-mobile.webp',
                'overlay' => 'from-[#f4f1ea]/92 via-[#f4f1ea]/72 to-transparent',
                'cta_class' => 'bg-[#164B35] hover:bg-[#103A2A] text-white',
            ],
            [
                'id' => 3,
                'theme' => 'dark',
                'title_bn' => 'পছন্দের পণ্যে দারুণ সব অফার!',
                'title_en' => 'Exciting Offers on Your Favorite Products!',
                'subtitle_bn' => 'সারা বাংলাদেশে ক্যাশ অন ডেলিভারি সুবিধা।',
                'subtitle_en' => 'Nationwide Cash on Delivery available across all 64 districts.',
                'cta_bn' => 'অফারগুলো দেখুন',
                'cta_en' => 'View Offers',
                'url' => '/products?collection=special',
                'image' => 'images/banners/hero-special-offers.webp',
                'mobile_image' => 'images/banners/hero-special-offers-mobile.webp',
                'overlay' => 'from-[#0e3426]/88 via-[#164B35]/50 to-transparent',
                'cta_class' => 'bg-[#F58232] hover:bg-[#DE6F22] text-white',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function products(): array
    {
        $items = [
            [
                'id' => 1,
                'slug' => 'aura-anc-wireless-earbuds-pro',
                'sku' => 'DB-EL-101',
                'name_bn' => 'অরা প্রো অ্যাক্টিভ নয়েজ ক্যান্সেলিং ইয়ারবাডস',
                'name_en' => 'Aura Pro ANC Wireless Earbuds',
                'category' => 'electronics',
                'price' => 1490,
                'old_price' => 2450,
                'sold' => 1248,
                'stock' => 42,
                'rating' => 4.8,
                'reviews_count' => 186,
                'image' => 'images/prod-earbuds.jpg',
                'gallery' => ['images/prod-earbuds.jpg', 'images/prod-headphones.jpg', 'images/hero-electronics.jpg'],
                'collections' => ['trending', 'viral', 'popular', 'special'],
                'short_bn' => '৩৬ ঘণ্টা ব্যাটারি ব্যাকআপ, ব্লুটুথ ৫.৩ ও গভীর বেস সাউন্ড।',
                'short_en' => '36-hour total playtime, Bluetooth 5.3, and deep bass audio.',
                'description_bn' => 'দৈনন্দিন মিউজিক, কল এবং গেমিংয়ের জন্য তৈরি অরা প্রো ইয়ারবাডসে রয়েছে উন্নত নয়েজ ক্যান্সেলেশন, দ্রুত টাইপ-সি চার্জিং এবং ঘাম-প্রতিরোধী IPX5 ডিজাইন।',
                'description_en' => 'Engineered for music, crystal-clear calls, and low-latency gaming with active noise cancellation, fast USB-C charging, and IPX5 sweat resistance.',
                'specs' => [
                    'Bluetooth' => '5.3 (10m range)',
                    'Battery' => '6h earbuds / 36h with case',
                    'Water Resistance' => 'IPX5',
                    'Warranty' => '6 Months Replacement',
                ],
                'created_days_ago' => 2,
            ],
            [
                'id' => 2,
                'slug' => 'studio-wireless-anc-headphones',
                'sku' => 'DB-EL-102',
                'name_bn' => 'স্টুডিও নয়েজ ক্যান্সেলিং ওভার-ইয়ার হেডফোন',
                'name_en' => 'Studio Wireless Over-Ear Headphones',
                'category' => 'electronics',
                'price' => 2650,
                'old_price' => 3900,
                'sold' => 614,
                'stock' => 19,
                'rating' => 4.9,
                'reviews_count' => 98,
                'image' => 'images/prod-headphones.jpg',
                'gallery' => ['images/prod-headphones.jpg', 'images/prod-earbuds.jpg', 'images/hero-electronics.jpg'],
                'collections' => ['trending', 'new', 'popular'],
                'short_bn' => 'সফট মেমোরি ফোম কুশন ও ৫০ ঘণ্টা নন-স্টপ প্লেব্যাক।',
                'short_en' => 'Plush memory foam earcups and 50 hours of wireless playback.',
                'description_bn' => 'অনলাইন ক্লাস, অফিস মিটিং কিংবা ভ্রমণের জন্য আরামদায়ক ফোল্ডেবল হেডফোন। ওয়্যারলেস ও AUX উভয় মোডে ব্যবহার করা যায়।',
                'description_en' => 'Foldable comfort for meetings, travel, and immersive audio. Supports both Bluetooth 5.3 and wired 3.5mm AUX listening.',
                'specs' => [
                    'Driver' => '40mm Dynamic Hi-Fi',
                    'Playtime' => '50 Hours',
                    'Charging' => 'USB-C Fast Charge',
                    'Weight' => '235g',
                ],
                'created_days_ago' => 4,
            ],
            [
                'id' => 3,
                'slug' => 'royal-forest-embroidered-panjabi',
                'sku' => 'DB-FA-201',
                'name_bn' => 'রয়্যাল ফরেস্ট এমব্রয়ডারি কটন প্রিমিয়াম পাঞ্জাবি',
                'name_en' => 'Royal Forest Embroidered Cotton Panjabi',
                'category' => 'fashion',
                'price' => 1590,
                'old_price' => 2250,
                'sold' => 876,
                'stock' => 36,
                'rating' => 4.9,
                'reviews_count' => 164,
                'image' => 'images/prod-panjabi.jpg',
                'gallery' => ['images/prod-panjabi.jpg', 'images/hero-fashion.jpg', 'images/prod-watch.jpg'],
                'collections' => ['trending', 'viral', 'new', 'popular'],
                'short_bn' => '১০০% সুতি কাপড়, নিখুঁত এমব্রয়ডারি ও স্লিম ফিট কাটিং।',
                'short_en' => '100% breathable cotton with refined collar embroidery.',
                'description_bn' => 'উৎসব, জুম্মা কিংবা বিশেষ অনুষ্ঠানে মানানসই প্রিমিয়াম ডার্ক গ্রিন পাঞ্জাবি। রঙ ও সেলাইয়ের মান শতভাগ নিশ্চয়তা।',
                'description_en' => 'Tailored Bangladeshi semi-fitted panjabi crafted from soft long-staple cotton with tonal chest embroidery.',
                'specs' => [
                    'Fabric' => '100% Combed Cotton',
                    'Sizes' => 'M (40), L (42), XL (44), XXL (46)',
                    'Color' => 'Forest Green',
                    'Care' => 'Gentle Machine Wash',
                ],
                'created_days_ago' => 1,
            ],
            [
                'id' => 4,
                'slug' => 'classic-cream-gold-jamdani-saree',
                'sku' => 'DB-FA-202',
                'name_bn' => 'ক্রিম-গোল্ড ঐতিহ্যবাহী জামদানি সিল্ক শাড়ি',
                'name_en' => 'Classic Cream & Gold Jamdani Silk Saree',
                'category' => 'fashion',
                'price' => 2890,
                'old_price' => 4200,
                'sold' => 495,
                'stock' => 15,
                'rating' => 4.9,
                'reviews_count' => 112,
                'image' => 'images/prod-saree.jpg',
                'gallery' => ['images/prod-saree.jpg', 'images/prod-watch.jpg', 'images/prod-skincare.jpg'],
                'collections' => ['trending', 'viral', 'new', 'special'],
                'short_bn' => 'হালকা ওজন, উজ্জ্বল গোল্ডেন জরি ওয়ার্ক ও ব্লাউজ পিসসহ।',
                'short_en' => 'Lightweight festive drape with golden motif weaving and blouse piece.',
                'description_bn' => 'বিয়ে, দাওয়াত ও উৎসবের জন্য অত্যন্ত রুচিশীল জামদানি সিল্ক শাড়ি। প্রতিটি শাড়ির সাথে থাকছে ম্যাচিং ব্লাউজ পিস।',
                'description_en' => 'Handloom-inspired Jamdani silk saree woven with intricate golden motifs for weddings and celebrations.',
                'specs' => [
                    'Material' => 'Half Silk Jamdani',
                    'Length' => '12 Haat + Blouse Piece',
                    'Color' => 'Cream & Antique Gold',
                    'Origin' => 'Narayanganj, BD',
                ],
                'created_days_ago' => 3,
            ],
            [
                'id' => 5,
                'slug' => 'minimal-rose-gold-leather-watch',
                'sku' => 'DB-WJ-301',
                'name_bn' => 'মিনিমালিস্ট রোজ-গোল্ড লেদার অ্যানালগ ঘড়ি',
                'name_en' => 'Minimalist Rose-Gold Leather Analog Watch',
                'category' => 'watches-jewelry',
                'price' => 1350,
                'old_price' => 2100,
                'sold' => 583,
                'stock' => 24,
                'rating' => 4.7,
                'reviews_count' => 76,
                'image' => 'images/prod-watch.jpg',
                'gallery' => ['images/prod-watch.jpg', 'images/prod-wallet.jpg', 'images/hero-fashion.jpg'],
                'collections' => ['popular', 'new', 'special', 'trending'],
                'short_bn' => 'জাপানিজ কোয়ার্টজ মুভমেন্ট, জেনুইন লেদার স্ট্র্যাপ ও প্রিমিয়াম বক্স।',
                'short_en' => 'Japanese quartz movement, supple leather strap, and gift box.',
                'description_bn' => 'নিজের ব্যবহার বা প্রিয়জনকে উপহার দেওয়ার জন্য চমৎকার ক্লাসিক ডিজাইনের অ্যানালগ ঘড়ি।',
                'description_en' => 'Clean minimalist dial paired with scratch-resistant glass and a stitched genuine brown leather strap.',
                'specs' => [
                    'Movement' => 'Japanese Quartz',
                    'Case Size' => '40mm Alloy',
                    'Water Resistance' => '3ATM Splash Proof',
                    'Strap' => 'Brown Leather',
                ],
                'created_days_ago' => 6,
            ],
            [
                'id' => 6,
                'slug' => 'nordic-matte-electric-gooseneck-kettle',
                'sku' => 'DB-KT-401',
                'name_bn' => 'ম্যাট ব্ল্যাক ইলেকট্রিক গুজনেক কেটলি (১.০ লিটার)',
                'name_en' => 'Nordic Matte Electric Gooseneck Kettle',
                'category' => 'kitchen-accessories',
                'price' => 1890,
                'old_price' => 2690,
                'sold' => 418,
                'stock' => 21,
                'rating' => 4.8,
                'reviews_count' => 64,
                'image' => 'images/prod-kettle.jpg',
                'gallery' => ['images/prod-kettle.jpg', 'images/hero-home.jpg', 'images/prod-lamp.jpg'],
                'collections' => ['trending', 'new', 'special'],
                'short_bn' => 'ফুড-গ্রেড ৩০৪ স্টেইনলেস স্টিল ও অটো শাট-অফ নিরাপত্তা সুবিধা।',
                'short_en' => 'Food-grade 304 stainless steel with rapid boil and auto shut-off.',
                'description_bn' => 'কফি, গ্রিন টি ও দ্রুত গরম পানির জন্য প্রিমিয়াম কাঠের হ্যান্ডেলযুক্ত ইলেকট্রিক কেটলি।',
                'description_en' => 'Precision gooseneck pour control with solid wood handle accent, 1200W quick heating, and boil-dry protection.',
                'specs' => [
                    'Capacity' => '1.0 Liter',
                    'Power' => '1200W / 220V',
                    'Material' => '304 Stainless Steel',
                    'Safety' => 'Auto Shut-off',
                ],
                'created_days_ago' => 5,
            ],
            [
                'id' => 7,
                'slug' => 'sage-cordless-led-touch-lamp',
                'sku' => 'DB-HL-501',
                'name_bn' => 'মিনিমাল কর্ডলেস রিচার্জেবল LED টাচ টেবিল ল্যাম্প',
                'name_en' => 'Cordless Rechargeable LED Touch Table Lamp',
                'category' => 'home-living',
                'price' => 1190,
                'old_price' => 1750,
                'sold' => 764,
                'stock' => 33,
                'rating' => 4.8,
                'reviews_count' => 91,
                'image' => 'images/prod-lamp.jpg',
                'gallery' => ['images/prod-lamp.jpg', 'images/hero-home.jpg', 'images/prod-kettle.jpg'],
                'collections' => ['trending', 'viral', 'new', 'popular'],
                'short_bn' => '৩টি ওয়ার্ম লাইট মোড, টাচ ডিমিং ও লোডশেডিং-বান্ধব ব্যাটারি।',
                'short_en' => '3 warm lighting modes, stepless touch dimming, long battery life.',
                'description_bn' => 'পড়ার টেবিল, বেডসাইড বা ডাইনিংয়ের জন্য নান্দনিক সেজ-গ্রিন ও ব্রাস ফিনিশের রিচার্জেবল ল্যাম্প।',
                'description_en' => 'Soft eye-friendly warm illumination ideal for study desks, bedrooms, and backup lighting during power cuts.',
                'specs' => [
                    'Light Modes' => 'Warm / Neutral / Soft White',
                    'Control' => 'Touch Dimmer',
                    'Runtime' => '8–18 Hours',
                    'Material' => 'Metal & Acrylic',
                ],
                'created_days_ago' => 7,
            ],
            [
                'id' => 8,
                'slug' => 'glow-vitamin-c-serum-cream-set',
                'sku' => 'DB-BC-601',
                'name_bn' => 'গ্লো ভিটামিন সি সিরাম ও হাইড্রেটিং ক্রিম কম্বো',
                'name_en' => 'Glow Vitamin C Serum & Cream Skincare Set',
                'category' => 'beauty-care',
                'price' => 1290,
                'old_price' => 1850,
                'sold' => 1085,
                'stock' => 40,
                'rating' => 4.7,
                'reviews_count' => 154,
                'image' => 'images/prod-skincare.jpg',
                'gallery' => ['images/prod-skincare.jpg', 'images/prod-lamp.jpg', 'images/prod-saree.jpg'],
                'collections' => ['viral', 'popular', 'special'],
                'short_bn' => 'ত্বকের উজ্জ্বলতা বাড়াতে ও আর্দ্রতা ধরে রাখতে ডার্মাটোলজিস্ট টেস্টেড।',
                'short_en' => 'Brightening Vitamin C serum paired with lightweight daily moisturizer.',
                'description_bn' => 'প্রতিদিনের স্কিনকেয়ার রুটিনে ত্বককে সতেজ, কোমল ও উজ্জ্বল রাখতে ভিটামিন সি এবং হায়ালুরনিক অ্যাসিড সমৃদ্ধ কম্বো।',
                'description_en' => 'Gentle daily combo formulated with Vitamin C and hyaluronic acid to support even tone and lasting hydration.',
                'specs' => [
                    'Serum Size' => '30ml Glass Dropper',
                    'Cream Size' => '50ml Jar',
                    'Skin Type' => 'All Skin Types',
                    'Formula' => 'Paraben-Free',
                ],
                'created_days_ago' => 8,
            ],
            [
                'id' => 9,
                'slug' => 'urban-waterproof-laptop-backpack',
                'sku' => 'DB-BT-701',
                'name_bn' => 'আর্বান ওয়াটারপ্রুফ ১৫.৬" ল্যাপটপ ব্যাকপ্যাক',
                'name_en' => 'Urban Water-Resistant 15.6" Laptop Backpack',
                'category' => 'bags-travel',
                'price' => 1450,
                'old_price' => 2200,
                'sold' => 825,
                'stock' => 27,
                'rating' => 4.8,
                'reviews_count' => 118,
                'image' => 'images/prod-backpack.jpg',
                'gallery' => ['images/prod-backpack.jpg', 'images/prod-wallet.jpg', 'images/prod-earbuds.jpg'],
                'collections' => ['trending', 'popular', 'viral'],
                'short_bn' => 'অ্যান্টি-থেফট পকেট, ইউএসবি চার্জিং পোর্ট ও বৃষ্টিরোধী ফেব্রিক।',
                'short_en' => 'Padded laptop sleeve, anti-theft pocket, and water-resistant shell.',
                'description_bn' => 'অফিস, ভার্সিটি ও ভ্রমণের জন্য প্রশস্ত কম্পার্টমেন্টসহ হালকা ও টেকসই ব্যাকপ্যাক।',
                'description_en' => 'Structured multi-compartment backpack with ergonomic mesh back panel and luggage strap for travel.',
                'specs' => [
                    'Capacity' => '24L',
                    'Laptop Fit' => 'Up to 15.6 inch',
                    'Material' => 'Oxford Water-Resistant',
                    'Weight' => '720g',
                ],
                'created_days_ago' => 10,
            ],
            [
                'id' => 10,
                'slug' => 'handcrafted-genuine-leather-wallet',
                'sku' => 'DB-BT-702',
                'name_bn' => 'হ্যান্ডক্রাফটেড জেনুইন লেদার বাইফোল্ড ওয়ালেট',
                'name_en' => 'Handcrafted Genuine Leather Bifold Wallet',
                'category' => 'bags-travel',
                'price' => 690,
                'old_price' => 1100,
                'sold' => 1412,
                'stock' => 70,
                'rating' => 4.7,
                'reviews_count' => 173,
                'image' => 'images/prod-wallet.jpg',
                'gallery' => ['images/prod-wallet.jpg', 'images/prod-watch.jpg', 'images/prod-backpack.jpg'],
                'collections' => ['popular', 'special', 'viral', 'combo-offers'],
                'short_bn' => '১০০% আসল গরুর চামড়া, ৮টি কার্ড স্লট ও RFID প্রটেকশন।',
                'short_en' => 'Full-grain cowhide leather with 8 card slots and RFID lining.',
                'description_bn' => 'পাতলা ডিজাইনের মধ্যে পর্যাপ্ত কার্ড ও নোট রাখার জায়গা। উপহারের জন্য আকর্ষণীয় বক্সসহ ডেলিভারি।',
                'description_en' => 'Slim stitched everyday wallet built from aged tan genuine leather and delivered in a gift-ready box.',
                'specs' => [
                    'Material' => 'Full-Grain Cowhide',
                    'Slots' => '8 Card Slots + 2 Cash',
                    'Protection' => 'RFID Blocking',
                    'Color' => 'Dark Tan',
                ],
                'created_days_ago' => 12,
            ],
            [
                'id' => 11,
                'slug' => 'dream-tech-starter-combo',
                'sku' => 'DB-CB-801',
                'name_bn' => 'ড্রিম টেক কম্বো (হেডফোন + ইয়ারবাডস + স্মার্টওয়াচ সেট)',
                'name_en' => 'Dream Tech Bundle (Headphones + Earbuds + Watch)',
                'category' => 'electronics',
                'price' => 4490,
                'old_price' => 6990,
                'sold' => 318,
                'stock' => 12,
                'rating' => 4.9,
                'reviews_count' => 53,
                'image' => 'images/hero-electronics.jpg',
                'gallery' => ['images/hero-electronics.jpg', 'images/prod-headphones.jpg', 'images/prod-earbuds.jpg'],
                'collections' => ['special', 'viral', 'combo-offers', 'new'],
                'short_bn' => '৩টি প্রিমিয়াম গ্যাজেট একসাথে বিশেষ কম্বো ছাড়ে — ২৫০০ টাকা সাশ্রয়!',
                'short_en' => 'Complete 3-piece gadget gift set at a massive bundle discount.',
                'description_bn' => 'নিজের ব্যবহার বা প্রিয়জনকে উপহার দেওয়ার জন্য ড্রিম বাজারের সেরা ভ্যালু টেক কম্বো প্যাক।',
                'description_en' => 'Save big with our curated smart audio and wearable combo backed by nationwide COD and replacement warranty.',
                'specs' => [
                    'Included' => 'Headphones, Earbuds & Smartwatch',
                    'Warranty' => '6 Months Replacement',
                    'Packaging' => 'Premium Gift Box',
                ],
                'created_days_ago' => 1,
            ],
            [
                'id' => 12,
                'slug' => 'modern-kitchen-living-bundle',
                'sku' => 'DB-KT-402',
                'name_bn' => 'মডার্ন কিচেন ও ডাইনিং এসেনশিয়াল সেট',
                'name_en' => 'Modern Kitchen & Dining Essentials Set',
                'category' => 'kitchen-accessories',
                'price' => 3290,
                'old_price' => 4800,
                'sold' => 204,
                'stock' => 0,
                'rating' => 4.6,
                'reviews_count' => 38,
                'image' => 'images/hero-home.jpg',
                'gallery' => ['images/hero-home.jpg', 'images/prod-kettle.jpg', 'images/prod-lamp.jpg'],
                'collections' => ['special', 'new', 'combo-offers'],
                'short_bn' => 'ম্যাট কেটলি, সিরামিক ডিনারওয়্যার ও উডেন অর্গানাইজারের স্মার্ট সেট।',
                'short_en' => 'Curated matte kettle, ceramic dining pieces, and wooden organizer set.',
                'description_bn' => 'নতুন সংসার বা রান্নাঘর সাজাতে আধুনিক ডিজাইনের সম্পূর্ণ কিচেন কম্বো। বর্তমানে স্টক শেষ — শীঘ্রই রিস্টক হচ্ছে।',
                'description_en' => 'A cohesive home upgrade bundle designed for clean countertops. Currently sold out — restocking soon.',
                'specs' => [
                    'Set Includes' => 'Kettle, Ceramic Bowls & Wood Stand',
                    'Finish' => 'Matte Black & Natural Wood',
                    'Status' => 'Restocking Soon',
                ],
                'created_days_ago' => 9,
            ],
        ];

        return array_map(function (array $item): array {
            $item['discount_percent'] = $item['old_price'] > $item['price']
                ? (int) round((($item['old_price'] - $item['price']) / $item['old_price']) * 100)
                : 0;
            $item['savings'] = max(0, $item['old_price'] - $item['price']);
            $item['in_stock'] = $item['stock'] > 0;

            return $item;
        }, $items);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function collection(string $collectionName, int $limit = 8): Collection
    {
        return collect(self::products())
            ->filter(fn (array $p) => in_array($collectionName, $p['collections'], true))
            ->take($limit)
            ->values();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        return collect(self::products())->firstWhere('slug', $slug);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        return collect(self::products())->firstWhere('id', $id);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function categoryBySlug(string $slug): ?array
    {
        return collect(self::categories())->firstWhere('slug', $slug);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function reviewsForProduct(int $productId): array
    {
        return [
            [
                'name' => 'তানভীর আহমেদ',
                'location' => 'ধানমন্ডি, ঢাকা',
                'rating' => 5,
                'date' => '২ দিন আগে',
                'comment' => 'পণ্যের মান একদম ছবির মতোই সুন্দর! মাত্র ২৪ ঘণ্টায় হাতে পেয়েছি। ক্যাশ অন ডেলিভারি সুবিধা থাকায় নিশ্চিন্তে অর্ডার করতে পেরেছি।',
                'verified' => true,
            ],
            [
                'name' => 'নুসরাত জাহান',
                'location' => 'পাঁচলাইশ, চট্টগ্রাম',
                'rating' => 5,
                'date' => '৫ দিন আগে',
                'comment' => 'প্যাকেজিং খুব ভালো ছিল এবং প্রাইস অনুযায়ী কোয়ালিটি অসাধারণ। ভবিষ্যতে আবারও ড্রিম বাজার থেকে অর্ডার করবো।',
                'verified' => true,
            ],
            [
                'name' => 'মাহমুদুল হাসান',
                'location' => 'জিন্দাবাজার, সিলেট',
                'rating' => 4,
                'date' => '১ সপ্তাহ আগে',
                'comment' => 'ভালো পণ্য। ডেলিভারি ৩ দিনের মধ্যে পেয়েছি, কাস্টমার সার্ভিসও বেশ আন্তরিক।',
                'verified' => true,
            ],
        ];
    }

    /**
     * Demo orders for Order Tracking UI.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function demoOrders(): array
    {
        return [
            [
                'order_id' => 'DB-10482',
                'phone' => '01711223344',
                'customer_name' => 'রাশেদ করিম',
                'address' => 'মিরপুর ১০, ঢাকা-১২১৬',
                'delivery_zone' => 'inside_dhaka',
                'delivery_charge' => 60,
                'total' => 1550,
                'status' => 'with_courier',
                'created_at' => '২৬ ডিসেম্বর ২০২৬, দুপুর ২:১৫',
                'eta' => '২৭ ডিসেম্বর ২০২৬',
                'courier' => 'Steadfast Courier (Track: ST-88412)',
                'items' => [
                    ['name_bn' => 'অরা প্রো অ্যাক্টিভ নয়েজ ক্যান্সেলিং ইয়ারবাডস', 'qty' => 1, 'price' => 1490],
                ],
            ],
            [
                'order_id' => 'DB-10479',
                'phone' => '01811223344',
                'customer_name' => 'সাদিয়া ইসলাম',
                'address' => 'আগ্রাবাদ, চট্টগ্রাম',
                'delivery_zone' => 'outside_dhaka',
                'delivery_charge' => 120,
                'total' => 3010,
                'status' => 'processing',
                'created_at' => '২৫ ডিসেম্বর ২০২৬, সন্ধ্যা ৬:৪০',
                'eta' => '২৯ ডিসেম্বর ২০২৬',
                'courier' => 'Pathao Courier (Preparing)',
                'items' => [
                    ['name_bn' => 'ক্রিম-গোল্ড ঐতিহ্যবাহী জামদানি সিল্ক শাড়ি', 'qty' => 1, 'price' => 2890],
                ],
            ],
            [
                'order_id' => 'DB-10455',
                'phone' => '01911223344',
                'customer_name' => 'ফাহিম চৌধুরী',
                'address' => 'উত্তরা সেক্টর ৭, ঢাকা',
                'delivery_zone' => 'inside_dhaka',
                'delivery_charge' => 60,
                'total' => 1650,
                'status' => 'delivered',
                'created_at' => '২০ ডিসেম্বর ২০২৬, সকাল ১১:১০',
                'eta' => '২১ ডিসেম্বর ২০২৬ (ডেলিভারড)',
                'courier' => 'RedX (Delivered)',
                'items' => [
                    ['name_bn' => 'রয়্যাল ফরেস্ট এমব্রয়ডারি কটন প্রিমিয়াম পাঞ্জাবি', 'qty' => 1, 'price' => 1590],
                ],
            ],
        ];
    }

    public static function localizedName(array $item, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? ($item['name_en'] ?? $item['name_bn']) : ($item['name_bn'] ?? $item['name_en']);
    }

    public static function formatBdt(int|float $amount): string
    {
        return '৳'.number_format((float) $amount, 0, '.', ',');
    }
}
