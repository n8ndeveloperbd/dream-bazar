@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
    $brand = config('dreambazar.brand');
    $title = \App\Support\DemoCatalog::localizedName($product);
    $gallery = $product['gallery'] ?? [$product['image']];
    $inStock = (bool) ($product['in_stock'] ?? true);
    $whatsappText = urlencode(($isEn ? 'Hello Dream Bazar, I want to order: ' : 'হ্যালো ড্রিম বাজার, আমি অর্ডার করতে চাই: ').$title.' (SKU: '.$product['sku'].') - '.url()->current());
@endphp

@section('title', $title.' — Dream Bazar')

@section('content')
    <div
        class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8"
        x-data="{
            activeImg: '{{ asset($gallery[0]) }}',
            qty: 1,
            lightboxOpen: false,
            inc() { if (this.qty < 20) this.qty++; },
            dec() { if (this.qty > 1) this.qty--; }
        }"
        @keydown.escape.window="lightboxOpen = false"
    >
        {{-- Breadcrumb --}}
        <nav class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm text-[#777777] mb-5" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#164B35]">{{ $isEn ? 'Home' : 'হোম' }}</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('products.index') }}" class="hover:text-[#164B35]">{{ $isEn ? 'Products' : 'পণ্যসমূহ' }}</a>
            @if($category)
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <a href="{{ route('products.index', ['category' => $category['slug']]) }}" class="hover:text-[#164B35]">
                    {{ $isEn ? $category['name_en'] : $category['name_bn'] }}
                </a>
            @endif
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#202820] font-medium truncate max-w-[260px]">{{ $title }}</span>
        </nav>

        {{-- Main Purchase Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10">
            {{-- Left: Image Gallery & Lightbox --}}
            <div class="lg:col-span-5 space-y-3">
                <div class="relative aspect-square rounded-2xl overflow-hidden bg-[#F7F8F6] border border-gray-200 group cursor-zoom-in" @click="lightboxOpen = true">
                    <img
                        :src="activeImg"
                        alt="{{ $title }}"
                        class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"
                    >
                    @if($product['discount_percent'] > 0)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-[#F58232] text-white text-xs font-bold shadow-sm">
                            -{{ $product['discount_percent'] }}%
                        </span>
                    @endif
                    <button
                        type="button"
                        @click.stop="lightboxOpen = true"
                        class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[#202820] shadow-md flex items-center justify-center"
                        aria-label="{{ $isEn ? 'Zoom image' : 'ছবি বড় করুন' }}"
                    >
                        <i data-lucide="zoom-in" class="w-4 h-4"></i>
                    </button>
                </div>

                {{-- Thumbnails --}}
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach($gallery as $imgPath)
                        @php $fullUrl = asset($imgPath); @endphp
                        <button
                            type="button"
                            @click="activeImg = '{{ $fullUrl }}'"
                            class="aspect-square rounded-xl overflow-hidden border-2 bg-[#F7F8F6] transition-all cursor-pointer"
                            :class="activeImg === '{{ $fullUrl }}' ? 'border-[#164B35] ring-2 ring-[#164B35]/20' : 'border-gray-200 opacity-75 hover:opacity-100'"
                        >
                            <img src="{{ $fullUrl }}" alt="{{ $title }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Right: Details & CTAs --}}
            <div class="lg:col-span-7 space-y-5">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-[#F7F8F6] border border-gray-200 text-xs font-semibold text-[#777777]">
                            SKU: {{ $product['sku'] }}
                        </span>
                        @if($inStock)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                {{ $isEn ? 'In Stock ('.$product['stock'].')' : 'স্টকে আছে ('.$product['stock'].' টি)' }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                                {{ $isEn ? 'Out of Stock' : 'স্টক শেষ' }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-[#202820] leading-snug">{{ $title }}</h1>

                    {{-- Rating & Sold --}}
                    <div class="flex flex-wrap items-center gap-3 mt-2.5 text-sm">
                        <div class="inline-flex items-center gap-1 font-semibold text-[#202820]">
                            <span class="text-amber-400">★★★★★</span>
                            <span>{{ number_format((float) $product['rating'], 1) }}</span>
                            <span class="text-[#777777] font-normal">({{ $product['reviews_count'] }} {{ $isEn ? 'reviews' : 'রিভিউ' }})</span>
                        </div>
                        <span class="text-gray-300">|</span>
                        <span class="text-[#777777]">{{ number_format((int) $product['sold']) }} {{ $isEn ? 'sold' : 'টি বিক্রি হয়েছে' }}</span>
                    </div>
                </div>

                {{-- Pricing Box --}}
                <div class="p-4 rounded-2xl bg-[#F7F8F6] border border-gray-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-baseline flex-wrap gap-3">
                        <span class="text-3xl font-bold text-[#164B35]">
                            {{ \App\Support\DemoCatalog::formatBdt($product['price']) }}
                        </span>
                        @if($product['old_price'] > $product['price'])
                            <span class="text-lg text-[#777777] line-through">
                                {{ \App\Support\DemoCatalog::formatBdt($product['old_price']) }}
                            </span>
                        @endif
                    </div>
                    @if($product['savings'] > 0)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#F58232]/15 text-[#DE6F22] text-xs font-bold">
                            {{ $isEn ? 'You save' : 'আপনি সাশ্রয় করছেন' }} {{ \App\Support\DemoCatalog::formatBdt($product['savings']) }}
                        </span>
                    @endif
                </div>

                <p class="text-sm sm:text-[15px] text-[#202820]/85 leading-relaxed">
                    {{ $isEn ? $product['short_en'] : $product['short_bn'] }}
                </p>

                {{-- Quantity & Primary Actions --}}
                <div class="space-y-3 pt-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-semibold text-[#202820]">{{ $isEn ? 'Quantity:' : 'পরিমাণ:' }}</span>
                        <div class="inline-flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden">
                            <button type="button" @click="dec()" class="w-10 h-10 flex items-center justify-center hover:bg-[#F7F8F6] cursor-pointer" aria-label="Decrease quantity">−</button>
                            <span x-text="qty" class="w-12 text-center font-bold text-sm"></span>
                            <button type="button" @click="inc()" class="w-10 h-10 flex items-center justify-center hover:bg-[#F7F8F6] cursor-pointer" aria-label="Increase quantity">+</button>
                        </div>

                        <button
                            type="button"
                            @click="window.dreamBazarToggleWishlist({{ (int) $product['id'] }})"
                            class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl border border-gray-200 bg-white text-sm font-semibold hover:border-red-300 transition-colors cursor-pointer"
                            :class="isWishlisted({{ (int) $product['id'] }}) ? 'text-red-500 border-red-200 bg-red-50/60' : 'text-[#202820]'"
                        >
                            <i data-lucide="heart" class="w-4 h-4"></i>
                            <span x-text="isWishlisted({{ (int) $product['id'] }}) ? '{{ $isEn ? 'Saved' : 'সেভড' }}' : '{{ $isEn ? 'Wishlist' : 'উইশলিস্ট' }}'"></span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button
                            type="button"
                            @if($inStock) @click="$dispatch('open-quick-order', { productId: {{ (int) $product['id'] }}, qty: qty })" @else disabled @endif
                            class="h-12 rounded-xl font-bold text-sm sm:text-base flex items-center justify-center gap-2 shadow-sm transition-colors {{ $inStock ? 'bg-[#F58232] hover:bg-[#DE6F22] text-white cursor-pointer' : 'bg-gray-200 text-gray-500 cursor-not-allowed' }}"
                        >
                            <i data-lucide="zap" class="w-4 h-4"></i>
                            <span>{{ $isEn ? 'Order Now (Cash on Delivery)' : 'এখনই অর্ডার করুন' }}</span>
                        </button>

                        <button
                            type="button"
                            @if($inStock) @click="$dispatch('add-to-cart', { productId: {{ (int) $product['id'] }}, qty: qty, openDrawer: true })" @else disabled @endif
                            class="h-12 rounded-xl font-bold text-sm sm:text-base flex items-center justify-center gap-2 border-2 transition-colors {{ $inStock ? 'border-[#164B35] bg-white hover:bg-[#164B35] text-[#164B35] hover:text-white cursor-pointer' : 'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                        >
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <span>{{ $isEn ? 'Add to Cart' : 'কার্টে যোগ করুন' }}</span>
                        </button>
                    </div>

                    {{-- WhatsApp & Call to Order --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a
                            href="https://wa.me/{{ $brand['whatsapp'] }}?text={{ $whatsappText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="h-11 rounded-xl bg-[#25D366] hover:bg-[#1da851] text-white text-sm font-semibold flex items-center justify-center gap-2 transition-colors"
                        >
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>{{ $isEn ? 'Order on WhatsApp' : 'হোয়াটসঅ্যাপে অর্ডার করুন' }}</span>
                        </a>
                        <a
                            href="tel:{{ $brand['phone_tel'] }}"
                            class="h-11 rounded-xl bg-[#103A2A] hover:bg-[#0c2d20] text-white text-sm font-semibold flex items-center justify-center gap-2 transition-colors"
                        >
                            <i data-lucide="phone-call" class="w-4 h-4"></i>
                            <span>{{ $isEn ? 'Call: ' : 'কল করুন: ' }}{{ $brand['phone'] }}</span>
                        </a>
                    </div>
                </div>

                {{-- Estimated Delivery Timeline --}}
                <div class="rounded-2xl border border-gray-200 p-4 space-y-2.5 bg-white">
                    <h2 class="text-sm font-bold text-[#202820] flex items-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4 text-[#164B35]"></i>
                        <span>{{ $isEn ? 'Estimated Delivery & Charges' : 'আনুমানিক ডেলিভারি সময় ও চার্জ' }}</span>
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach($deliveryZones as $zone)
                            <div class="p-3 rounded-xl bg-[#F7F8F6] border border-gray-200/70">
                                <div class="text-xs font-bold text-[#202820]">{{ $isEn ? $zone['label_en'] : $zone['label_bn'] }}</div>
                                <div class="text-sm font-bold text-[#164B35] mt-0.5">{{ \App\Support\DemoCatalog::formatBdt($zone['charge']) }}</div>
                                <div class="text-[11px] text-[#777777]">{{ $isEn ? $zone['eta_en'] : $zone['eta_bn'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Description, Specifications & Reviews --}}
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 space-y-6">
                <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-[#202820] mb-3">{{ $isEn ? 'Product Description' : 'পণ্যের বিস্তারিত বিবরণ' }}</h2>
                    <p class="text-sm sm:text-[15px] text-[#202820]/85 leading-relaxed">
                        {{ $isEn ? $product['description_en'] : $product['description_bn'] }}
                    </p>
                </section>

                @if(!empty($product['specs']))
                    <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-[#202820] mb-3">{{ $isEn ? 'Specifications' : 'স্পেসিফিকেশন' }}</h2>
                        <div class="divide-y divide-gray-100">
                            @foreach($product['specs'] as $label => $value)
                                <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                    <span class="text-[#777777] font-medium">{{ $label }}</span>
                                    <span class="text-[#202820] font-semibold text-right">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Customer Reviews & Rating Summary --}}
            <section class="lg:col-span-5 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-[#202820]">{{ $isEn ? 'Customer Reviews' : 'গ্রাহকদের মতামত' }}</h2>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-[#164B35]">{{ number_format((float) $product['rating'], 1) }}<span class="text-sm text-[#777777]">/5</span></div>
                        <div class="text-xs text-[#777777]">{{ $product['reviews_count'] }} {{ $isEn ? 'reviews' : 'টি রিভিউ' }}</div>
                    </div>
                </div>

                <div class="space-y-4 divide-y divide-gray-100">
                    @foreach($reviews as $rev)
                        <div class="pt-4 first:pt-0">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-sm font-bold text-[#202820]">{{ $rev['name'] }}</div>
                                    <div class="text-[11px] text-[#777777]">{{ $rev['location'] }} · {{ $rev['date'] }}</div>
                                </div>
                                <span class="text-amber-400 text-xs">{{ str_repeat('★', $rev['rating']) }}</span>
                            </div>
                            <p class="text-sm text-[#202820]/85 mt-2 leading-relaxed">{{ $rev['comment'] }}</p>
                            @if($rev['verified'])
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 mt-1.5">
                                    <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                                    {{ $isEn ? 'Verified Buyer' : 'ভেরিফায়েড ক্রেতা' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Related Products --}}
        <section class="mt-12">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl sm:text-2xl font-bold text-[#202820]">{{ $isEn ? 'Related Products' : 'একই ধরনের আরও পণ্য' }}</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#164B35] hover:text-[#F58232]">
                    {{ $isEn ? 'View All' : 'সব দেখুন' }} →
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>

        {{-- Image Lightbox Modal --}}
        <div
            x-show="lightboxOpen"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-[70] bg-black/85 flex items-center justify-center p-4"
            @click="lightboxOpen = false"
            role="dialog"
            aria-modal="true"
        >
            <button
                type="button"
                @click="lightboxOpen = false"
                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center cursor-pointer"
                aria-label="Close image preview"
            >
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <img :src="activeImg" alt="{{ $title }}" class="max-h-[86vh] max-w-[92vw] rounded-xl object-contain shadow-2xl" @click.stop>
        </div>
    </div>
@endsection
