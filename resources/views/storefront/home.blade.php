@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Dream Bazar — Trusted Online Shopping in Bangladesh' : 'ড্রিম বাজার — বাংলাদেশের বিশ্বস্ত অনলাইন শপ')

@section('content')
    {{-- HERO PROMOTIONAL BANNER CAROUSEL (1600x620 ~2.6:1 WebP, HTML Bengali Typography, Swipe & Reduced-Motion) --}}
    <section
        class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-4 sm:pt-6"
        x-data="{
            active: 0,
            total: {{ count($heroSlides) }},
            paused: false,
            reducedMotion: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            touchStartX: 0,
            timer: null,
            start() {
                if (this.reducedMotion) return;
                this.timer = setInterval(() => {
                    if (!this.paused) this.next();
                }, 5000);
            },
            next() { this.active = (this.active + 1) % this.total; },
            prev() { this.active = (this.active - 1 + this.total) % this.total; },
            onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
            onTouchEnd(e) {
                const diff = e.changedTouches[0].screenX - this.touchStartX;
                if (Math.abs(diff) > 45) { diff < 0 ? this.next() : this.prev(); }
            }
        }"
        x-init="start()"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        aria-label="{{ $isEn ? 'Promotional Offers' : 'বিশেষ অফার ব্যানার' }}"
        aria-roledescription="carousel"
    >
        <div
            class="relative rounded-[16px] overflow-hidden bg-[#103A2A] shadow-sm aspect-[960/560] sm:aspect-[1600/620] w-full select-none"
            @touchstart.passive="onTouchStart($event)"
            @touchend.passive="onTouchEnd($event)"
        >
            {{-- Horizontal Sliding Track --}}
            <div
                class="flex w-full h-full"
                :class="reducedMotion ? '' : 'transition-transform duration-500 ease-out'"
                :style="'transform: translateX(-' + (active * 100) + '%)'"
            >
                @foreach($heroSlides as $index => $slide)
                    @php $isLight = ($slide['theme'] ?? 'dark') === 'light'; @endphp
                    <div class="relative w-full h-full shrink-0" role="group" aria-roledescription="slide" aria-label="{{ ($index + 1).' / '.count($heroSlides) }}">
                        <picture class="block w-full h-full">
                            <source media="(max-width: 639px)" srcset="{{ asset($slide['mobile_image']) }}" width="960" height="560">
                            <img
                                src="{{ asset($slide['image']) }}"
                                alt="{{ $isEn ? $slide['title_en'] : $slide['title_bn'] }}"
                                width="1600"
                                height="620"
                                class="w-full h-full object-cover object-center"
                                @if($index === 0) fetchpriority="high" decoding="sync" @else loading="lazy" decoding="async" @endif
                            >
                        </picture>

                        {{-- Contrast Scrim for Readable Bengali Typography --}}
                        <div class="absolute inset-0 bg-gradient-to-r {{ $slide['overlay'] }}"></div>

                        {{-- Actual HTML Bengali/English Typography Overlay --}}
                        <div class="absolute inset-0 flex items-center px-5 sm:px-10 lg:px-14">
                            <div class="max-w-[78%] sm:max-w-lg space-y-2.5 sm:space-y-4 {{ $isLight ? 'text-[#103A2A]' : 'text-white' }}">
                                @if($index === 0)
                                    <h1 class="text-xl sm:text-3xl lg:text-[42px] font-bold leading-[1.18] tracking-tight {{ $isLight ? '' : 'drop-shadow-sm' }}">
                                        {{ $isEn ? $slide['title_en'] : $slide['title_bn'] }}
                                    </h1>
                                @else
                                    <h2 class="text-xl sm:text-3xl lg:text-[42px] font-bold leading-[1.18] tracking-tight {{ $isLight ? '' : 'drop-shadow-sm' }}">
                                        {{ $isEn ? $slide['title_en'] : $slide['title_bn'] }}
                                    </h2>
                                @endif

                                <p class="text-xs sm:text-[15px] lg:text-base leading-relaxed max-w-md {{ $isLight ? 'text-[#202820]/85 font-medium' : 'text-white/90' }}">
                                    {{ $isEn ? $slide['subtitle_en'] : $slide['subtitle_bn'] }}
                                </p>

                                <div class="pt-1">
                                    <a
                                        href="{{ url($slide['url']) }}"
                                        class="inline-flex items-center gap-2 h-9 sm:h-11 px-4 sm:px-6 rounded-xl text-xs sm:text-sm font-bold shadow-md transition-colors {{ $slide['cta_class'] }}"
                                    >
                                        <span>{{ $isEn ? $slide['cta_en'] : $slide['cta_bn'] }}</span>
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Prev / Next Controls --}}
            <button
                type="button"
                @click="prev()"
                class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-[#164B35] items-center justify-center shadow-md transition-all cursor-pointer"
                aria-label="{{ $isEn ? 'Previous slide' : 'আগের ব্যানার' }}"
            >
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>
            <button
                type="button"
                @click="next()"
                class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-[#164B35] items-center justify-center shadow-md transition-all cursor-pointer"
                aria-label="{{ $isEn ? 'Next slide' : 'পরের ব্যানার' }}"
            >
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>

            {{-- Three Pagination Indicators --}}
            <div class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2" role="tablist" aria-label="Slide indicators">
                @foreach($heroSlides as $index => $slide)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="active === {{ $index }}"
                        @click="active = {{ $index }}"
                        class="h-2 rounded-full transition-all cursor-pointer shadow-xs"
                        :class="active === {{ $index }} ? 'w-7 bg-[#F58232]' : 'w-2 bg-white/75 hover:bg-white'"
                        aria-label="{{ ($isEn ? 'Go to slide ' : 'ব্যানার ').($index + 1) }}"
                    ></button>
                @endforeach
            </div>
        </div>

        {{-- Trust Highlights Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 mt-4 sm:mt-5">
            <div class="flex items-center gap-3 p-3 sm:p-4 rounded-xl bg-[#F7F8F6] border border-gray-200/70">
                <div class="w-10 h-10 rounded-xl bg-[#164B35]/10 text-[#164B35] flex items-center justify-center shrink-0">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-bold text-[#202820] truncate">{{ $isEn ? 'Fast COD Delivery' : 'দ্রুত ক্যাশ অন ডেলিভারি' }}</div>
                    <div class="text-[11px] text-[#777777] truncate">{{ $isEn ? 'Across 64 districts' : 'সারা দেশের ৬৪ জেলায়' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 sm:p-4 rounded-xl bg-[#F7F8F6] border border-gray-200/70">
                <div class="w-10 h-10 rounded-xl bg-[#F58232]/12 text-[#F58232] flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-bold text-[#202820] truncate">{{ $isEn ? '100% Authentic' : '১০০% আসল পণ্য' }}</div>
                    <div class="text-[11px] text-[#777777] truncate">{{ $isEn ? 'Quality inspected' : 'যাচাইকৃত মানের নিশ্চয়তা' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 sm:p-4 rounded-xl bg-[#F7F8F6] border border-gray-200/70">
                <div class="w-10 h-10 rounded-xl bg-[#164B35]/10 text-[#164B35] flex items-center justify-center shrink-0">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-bold text-[#202820] truncate">{{ $isEn ? '7-Day Easy Return' : '৭ দিনের সহজ রিটার্ন' }}</div>
                    <div class="text-[11px] text-[#777777] truncate">{{ $isEn ? 'Hassle-free exchange' : 'ঝামেলামুক্ত পরিবর্তন সুবিধা' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 sm:p-4 rounded-xl bg-[#F7F8F6] border border-gray-200/70">
                <div class="w-10 h-10 rounded-xl bg-[#F58232]/12 text-[#F58232] flex items-center justify-center shrink-0">
                    <i data-lucide="headphones" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-bold text-[#202820] truncate">{{ $isEn ? 'Dedicated Support' : 'সরাসরি সাপোর্ট' }}</div>
                    <div class="text-[11px] text-[#777777] truncate">{{ $isEn ? '9 AM – 11 PM daily' : 'সকাল ৯টা – রাত ১১টা' }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- PRODUCT CATEGORY SECTION --}}
    <section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-9 sm:pt-12 pb-3">
        <div class="flex items-end justify-between gap-4 mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#202820] tracking-tight">
                    {{ $isEn ? 'Shop by Category' : 'জনপ্রিয় ক্যাটাগরি' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#777777] mt-0.5">
                    {{ $isEn ? 'Browse products by your favorite category' : 'আপনার পছন্দের ক্যাটাগরি থেকে পণ্য বেছে নিন' }}
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-[#164B35] hover:text-[#F58232] transition-colors whitespace-nowrap">
                <span>{{ $isEn ? 'All Categories' : 'সব দেখুন' }}</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="flex lg:grid lg:grid-cols-8 gap-3 overflow-x-auto lg:overflow-visible no-scrollbar pb-2">
            @foreach($categories as $cat)
                <a
                    href="{{ route('products.index', ['category' => $cat['slug']]) }}"
                    class="group w-[112px] sm:w-[126px] lg:w-auto shrink-0 flex flex-col items-center text-center p-2.5 sm:p-3 rounded-xl bg-white border border-gray-200/80 hover:border-[#164B35]/40 hover:shadow-md transition-all"
                >
                    <div class="w-full aspect-square rounded-lg bg-[#F7F8F6] overflow-hidden mb-2.5">
                        <img
                            src="{{ asset($cat['image']) }}"
                            alt="{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                    </div>
                    <div class="text-xs sm:text-[13px] font-semibold text-[#202820] group-hover:text-[#164B35] leading-snug line-clamp-2">
                        {{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}
                    </div>
                    <div class="text-[11px] text-[#777777] mt-0.5">
                        {{ $cat['product_count'] }} {{ $isEn ? 'items' : 'টি পণ্য' }}
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Dynamic Database-Driven Homepage Sections (Reordered & Controlled from Admin) --}}
    @foreach($homepageSections as $idx => $entry)
        @php
            $sec = $entry['section'];
            $secProducts = $entry['products'];
        @endphp
        <div class="{{ $idx % 2 === 1 ? 'bg-[#F7F8F6] border-y border-gray-200/70' : '' }}" data-homepage-section="{{ $sec->key }}">
            <x-product-carousel
                :sectionId="$sec->key"
                :badge="$isEn ? $sec->badge_en : $sec->badge_bn"
                :title="$isEn ? $sec->title_en : $sec->title_bn"
                :subtitle="$isEn ? $sec->subtitle_en : $sec->subtitle_bn"
                :viewAllUrl="$sec->view_all_url ? url($sec->view_all_url) : route('products.index')"
                :products="$secProducts"
            />
        </div>
        @if($idx === 2)
            <section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4">
                <div class="rounded-2xl bg-[#164B35] text-white overflow-hidden grid grid-cols-1 md:grid-cols-12 items-center">
                    <div class="md:col-span-7 p-6 sm:p-10 space-y-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F58232] text-xs font-bold">
                            <i data-lucide="flame" class="w-3.5 h-3.5"></i>
                            <span>{{ $isEn ? 'LIMITED TIME COMBO' : 'সীমিত সময়ের কম্বো অফার' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-bold leading-tight">
                            {{ $isEn ? 'Save Big on Curated Tech & Lifestyle Bundles' : 'স্পেশাল কম্বো প্যাকে দারুণ সাশ্রয় করুন' }}
                        </h2>
                        <p class="text-sm text-white/85 max-w-lg">
                            {{ $isEn ? 'Order now with Cash on Delivery — check your parcel before paying.' : 'কোনো অগ্রিম পেমেন্ট ছাড়াই ক্যাশ অন ডেলিভারিতে অর্ডার করুন, পণ্য দেখে মূল্য পরিশোধ করুন।' }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('products.index', ['collection' => 'special']) }}" class="inline-flex items-center gap-2 h-10 px-5 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white text-sm font-bold transition-colors">
                                <span>{{ $isEn ? 'Browse Special Offers' : 'বিশেষ অফার দেখুন' }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                    <div class="md:col-span-5 h-52 md:h-full">
                        <img src="{{ asset('images/hero-home.jpg') }}" alt="Dream Bazar Combo Offer" loading="lazy" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>
        @endif
    @endforeach
@endsection
