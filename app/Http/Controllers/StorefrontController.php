<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\HomepageSectionService;
use App\Services\PricingService;
use App\Services\StorefrontCatalogService;
use App\Services\StoreSettingsService;
use App\Support\StorefrontSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(Request $request): View
    {
        $isAdminPreview = $request->boolean('preview') && auth()->user()?->isAdminUser();
        $sections = HomepageSectionService::visible((bool) $isAdminPreview)->map(function ($section) {
            return [
                'section' => $section,
                'products' => $section->collection_key
                    ? StorefrontCatalogService::collection($section->collection_key, 8)
                    : collect(),
            ];
        });

        return view('storefront.home', [
            'heroSlides' => StorefrontCatalogService::heroSlides(),
            'categories' => StorefrontCatalogService::categories(),
            'homepageSections' => $sections,
            'isAdminPreview' => (bool) $isAdminPreview,
        ]);
    }

    public function products(): View
    {
        return view('storefront.products');
    }

    public function showProduct(string $slug): View
    {
        $product = StorefrontCatalogService::findBySlug($slug);
        abort_if(! $product, 404);

        $category = StorefrontCatalogService::categoryBySlug($product['category']);
        $reviews = StorefrontCatalogService::reviewsForProduct((int) $product['id']);
        $relatedProducts = StorefrontCatalogService::activeProducts()
            ->where('id', '!=', $product['id'])
            ->sortByDesc(fn (array $p) => $p['category'] === $product['category'] ? 1 : 0)
            ->take(4)
            ->values();

        return view('storefront.product-detail', [
            'product' => $product,
            'category' => $category,
            'reviews' => $reviews,
            'relatedProducts' => $relatedProducts,
            'deliveryZones' => PricingService::deliveryZones(),
        ]);
    }

    public function wishlist(): View
    {
        $ids = StorefrontSession::wishlist();
        $products = StorefrontCatalogService::activeProducts()
            ->filter(fn (array $p) => in_array((int) $p['id'], $ids, true))
            ->values();

        return view('storefront.wishlist', [
            'products' => $products,
        ]);
    }

    public function toggleWishlist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $productId = (int) $validated['product_id'];
        $product = StorefrontCatalogService::findById($productId);
        abort_if(! $product, 404);

        $wishlist = StorefrontSession::wishlist();
        if (in_array($productId, $wishlist, true)) {
            $wishlist = array_values(array_diff($wishlist, [$productId]));
            $added = false;
        } else {
            $wishlist[] = $productId;
            $added = true;
        }

        $request->session()->put(StorefrontSession::WISHLIST_KEY, $wishlist);

        return response()->json([
            'added' => $added,
            'count' => count($wishlist),
            'wishlist' => $wishlist,
            'message' => $added
                ? (app()->getLocale() === 'en' ? 'Added to wishlist' : 'উইশলিস্টে যোগ হয়েছে')
                : (app()->getLocale() === 'en' ? 'Removed from wishlist' : 'উইশলিস্ট থেকে সরানো হয়েছে'),
        ]);
    }

    public function orders(): View
    {
        $orders = Order::query()
            ->where('is_incomplete', false)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (Order $o) => [
                'order_id' => $o->order_number,
                'phone' => $o->customer_phone,
                'address' => $o->delivery_address,
                'total' => $o->total,
                'status' => $o->status,
                'created_at' => $o->created_at?->format('d M Y, h:i A') ?? '',
                'items' => $o->items_snapshot ?? [],
            ])
            ->all();

        return view('storefront.orders', [
            'orders' => $orders,
        ]);
    }

    public function trackOrder(): View
    {
        return view('storefront.track-order');
    }

    public function login(): View
    {
        return view('auth.login');
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function infoPage(string $page): View
    {
        $pages = [
            'about' => [
                'title_bn' => 'আমাদের সম্পর্কে',
                'title_en' => 'About Us',
                'body_bn' => StoreSettingsService::policyText('about_text', 'ড্রিম বাজার বাংলাদেশের একটি আধুনিক, গ্রাহক-কেন্দ্রিক ই-কমার্স প্ল্যাটফর্ম।'),
                'body_en' => StoreSettingsService::policyText('about_text', 'Dream Bazar is a modern, customer-first Bangladeshi e-commerce store.'),
            ],
            'contact' => [
                'title_bn' => 'যোগাযোগ করুন',
                'title_en' => 'Contact Us',
                'body_bn' => 'যেকোনো পণ্য, অর্ডার বা ডেলিভারি সংক্রান্ত তথ্যের জন্য আমাদের কাস্টমার কেয়ার টিমের সাথে প্রতিদিন সকাল ৯টা থেকে রাত ১১টা পর্যন্ত যোগাযোগ করতে পারেন।',
                'body_en' => 'Reach our support team daily from 9:00 AM to 11:00 PM via phone, WhatsApp, or email.',
            ],
            'return-policy' => [
                'title_bn' => 'রিটার্ন ও রিফান্ড পলিসি',
                'title_en' => 'Return & Refund Policy',
                'body_bn' => StoreSettingsService::policyText('return_policy', 'পণ্য হাতে পাওয়ার ৭ দিনের মধ্যে যেকোনো ত্রুটিপূর্ণ বা ভুল পণ্য সহজেই পরিবর্তন বা রিটার্ন করা যাবে।'),
                'body_en' => StoreSettingsService::policyText('return_policy', 'Damaged, defective, or incorrect items may be returned within 7 days of delivery.'),
            ],
            'privacy-policy' => [
                'title_bn' => 'প্রাইভেসি পলিসি',
                'title_en' => 'Privacy Policy',
                'body_bn' => StoreSettingsService::policyText('privacy_policy', 'গ্রাহকের নাম, মোবাইল নম্বর এবং ঠিকানা কেবল অর্ডার প্রক্রিয়াকরণ ও ডেলিভারির কাজে ব্যবহৃত হয়।'),
                'body_en' => StoreSettingsService::policyText('privacy_policy', 'Your contact details are used strictly for order fulfillment and customer support.'),
            ],
            'terms' => [
                'title_bn' => 'শর্তাবলী',
                'title_en' => 'Terms & Conditions',
                'body_bn' => StoreSettingsService::policyText('terms_text', 'ড্রিম বাজার থেকে অর্ডার করার সময় সঠিক মোবাইল নম্বর ও ঠিকানা প্রদান করা গ্রাহকের দায়িত্ব।'),
                'body_en' => StoreSettingsService::policyText('terms_text', 'Customers agree to provide accurate delivery contact details.'),
            ],
            'delivery-info' => [
                'title_bn' => 'ডেলিভারি তথ্য',
                'title_en' => 'Delivery Information',
                'body_bn' => 'আমরা বাংলাদেশের ৬৪ জেলায় ক্যাশ অন ডেলিভারি সুবিধা প্রদান করি।',
                'body_en' => 'We deliver across all 64 districts of Bangladesh with Cash on Delivery.',
            ],
        ];

        abort_if(! isset($pages[$page]), 404);

        return view('storefront.info', [
            'pageKey' => $page,
            'page' => $pages[$page],
            'zones' => PricingService::deliveryZones(),
        ]);
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, ['bn', 'en'], true)) {
            $request->session()->put('locale', $locale);
        }

        return back();
    }
}
