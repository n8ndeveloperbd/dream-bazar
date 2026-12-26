@php
    $isEn = app()->getLocale() === 'en';
    $collectionTitles = [
        'trending' => ['bn' => 'ট্রেন্ডিং প্রোডাক্ট', 'en' => 'Trending Products'],
        'viral' => ['bn' => 'ভাইরাল প্রোডাক্ট', 'en' => 'Viral Products'],
        'new' => ['bn' => 'নতুন কালেকশন', 'en' => 'New Collection'],
        'popular' => ['bn' => 'জনপ্রিয় পণ্য', 'en' => 'Popular Products'],
        'special' => ['bn' => 'বিশেষ অফার', 'en' => 'Special Offers'],
    ];

    $pageTitle = $currentCategory
        ? ($isEn ? $currentCategory['name_en'] : $currentCategory['name_bn'])
        : (isset($collectionTitles[$collection])
            ? ($isEn ? $collectionTitles[$collection]['en'] : $collectionTitles[$collection]['bn'])
            : ($isEn ? 'All Products' : 'সকল পণ্য'));
@endphp

<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-1.5 text-xs sm:text-sm text-[#777777] mb-4" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#164B35] transition-colors">{{ $isEn ? 'Home' : 'হোম' }}</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
        <a href="{{ route('products.index') }}" class="hover:text-[#164B35] transition-colors">{{ $isEn ? 'All Products' : 'সকল পণ্য' }}</a>
        @if($currentCategory || isset($collectionTitles[$collection]))
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#202820] font-medium">{{ $pageTitle }}</span>
        @endif
    </nav>

    {{-- Page Header + Sort Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 mb-6 border-b border-gray-200">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#202820] tracking-tight">{{ $pageTitle }}</h1>
            <p class="text-xs sm:text-sm text-[#777777] mt-1">
                {{ $products->count() }} {{ $isEn ? 'products found' : 'টি পণ্য পাওয়া গেছে' }}
                @if($search !== '')
                    · {{ $isEn ? 'Search:' : 'সার্চ:' }} <span class="font-semibold text-[#164B35]">"{{ $search }}"</span>
                @endif
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            {{-- Mobile Filter Trigger --}}
            <button
                type="button"
                wire:click="$set('mobileFiltersOpen', true)"
                class="lg:hidden inline-flex items-center gap-1.5 h-10 px-3.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-[#202820] hover:border-[#164B35]"
            >
                <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#164B35]"></i>
                <span>{{ $isEn ? 'Filters' : 'ফিল্টার' }}</span>
                @if($activeFilterCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full bg-[#F58232] text-white text-[10px] font-bold">{{ $activeFilterCount }}</span>
                @endif
            </button>

            {{-- Sort Select --}}
            <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                <label for="catalog-sort" class="hidden sm:inline text-xs font-semibold text-[#777777] whitespace-nowrap">
                    {{ $isEn ? 'Sort by:' : 'সাজান:' }}
                </label>
                <select
                    id="catalog-sort"
                    wire:model.live="sort"
                    class="w-full sm:w-52 h-10 px-3 rounded-xl border border-gray-200 bg-white text-sm text-[#202820] font-medium focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15"
                >
                    <option value="newest">{{ $isEn ? 'Newest first' : 'সর্বশেষ যুক্ত' }}</option>
                    <option value="popular">{{ $isEn ? 'Most popular' : 'সর্বাধিক জনপ্রিয়' }}</option>
                    <option value="price_asc">{{ $isEn ? 'Price: low to high' : 'দাম: কম থেকে বেশি' }}</option>
                    <option value="price_desc">{{ $isEn ? 'Price: high to low' : 'দাম: বেশি থেকে কম' }}</option>
                    <option value="discount_desc">{{ $isEn ? 'Highest discount' : 'সর্বোচ্চ ছাড়' }}</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Desktop Left Sidebar Filters --}}
        <aside class="hidden lg:block lg:col-span-3 sticky top-[130px] bg-white rounded-2xl border border-gray-200 p-5 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#202820] flex items-center gap-2">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'Filters' : 'ফিল্টারসমূহ' }}</span>
                </h2>
                @if($activeFilterCount > 0)
                    <button
                        type="button"
                        wire:click="clearFilters"
                        class="text-xs font-semibold text-[#F58232] hover:underline cursor-pointer"
                    >
                        {{ $isEn ? 'Clear all' : 'সব মুছুন' }}
                    </button>
                @endif
            </div>

            {{-- Search within catalog --}}
            <div>
                <label class="block text-xs font-bold text-[#202820] mb-2">{{ $isEn ? 'Search' : 'পণ্য খুঁজুন' }}</label>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ $isEn ? 'Name or SKU...' : 'নাম বা SKU...' }}"
                    class="w-full h-9 px-3 rounded-lg bg-[#F7F8F6] border border-gray-200 text-sm focus:outline-none focus:bg-white focus:border-[#164B35]"
                >
            </div>

            {{-- Categories --}}
            <div>
                <div class="text-xs font-bold text-[#202820] mb-2">{{ $isEn ? 'Category' : 'ক্যাটাগরি' }}</div>
                <div class="space-y-1">
                    <button
                        type="button"
                        wire:click="$set('category', '')"
                        class="w-full text-left px-2.5 py-1.5 rounded-lg text-sm transition-colors cursor-pointer {{ $category === '' ? 'bg-[#164B35] text-white font-semibold' : 'text-[#202820] hover:bg-[#F7F8F6]' }}"
                    >
                        {{ $isEn ? 'All Categories' : 'সকল ক্যাটাগরি' }}
                    </button>
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            wire:click="$set('category', '{{ $cat['slug'] }}')"
                            class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-sm transition-colors cursor-pointer {{ $category === $cat['slug'] ? 'bg-[#164B35] text-white font-semibold' : 'text-[#202820] hover:bg-[#F7F8F6]' }}"
                        >
                            <span>{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}</span>
                            <span class="text-[11px] {{ $category === $cat['slug'] ? 'text-white/80' : 'text-[#777777]' }}">{{ $cat['product_count'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Price Range --}}
            <div>
                <div class="text-xs font-bold text-[#202820] mb-2">{{ $isEn ? 'Price Range (৳)' : 'মূল্য সীমা (৳)' }}</div>
                <div class="grid grid-cols-2 gap-2">
                    <input
                        type="number"
                        min="0"
                        wire:model.live.debounce.400ms="minPrice"
                        placeholder="{{ $isEn ? 'Min' : 'সর্বনিম্ন' }}"
                        class="w-full h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-sm focus:outline-none focus:bg-white focus:border-[#164B35]"
                    >
                    <input
                        type="number"
                        min="0"
                        wire:model.live.debounce.400ms="maxPrice"
                        placeholder="{{ $isEn ? 'Max' : 'সর্বোচ্চ' }}"
                        class="w-full h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-sm focus:outline-none focus:bg-white focus:border-[#164B35]"
                    >
                </div>
            </div>

            {{-- Customer Rating --}}
            <div>
                <div class="text-xs font-bold text-[#202820] mb-2">{{ $isEn ? 'Customer Rating' : 'গ্রাহক রেটিং' }}</div>
                <div class="space-y-1.5 text-sm">
                    @foreach(['4.5' => '4.5+', '4' => '4.0+'] as $val => $label)
                        <label class="flex items-center gap-2 cursor-pointer text-[#202820] hover:text-[#164B35]">
                            <input type="radio" wire:model.live="minRating" value="{{ $val }}" class="accent-[#164B35]">
                            <span class="inline-flex items-center gap-1">
                                <span class="text-amber-500">★</span> {{ $label }} {{ $isEn ? '& up' : 'ও তার বেশি' }}
                            </span>
                        </label>
                    @endforeach
                    <label class="flex items-center gap-2 cursor-pointer text-[#777777]">
                        <input type="radio" wire:model.live="minRating" value="" class="accent-[#164B35]">
                        <span>{{ $isEn ? 'Any rating' : 'সব রেটিং' }}</span>
                    </label>
                </div>
            </div>

            {{-- In-stock only --}}
            <label class="flex items-center justify-between pt-3 border-t border-gray-100 cursor-pointer">
                <span class="text-sm font-semibold text-[#202820]">{{ $isEn ? 'In-stock only' : 'শুধু স্টকে থাকা পণ্য' }}</span>
                <input type="checkbox" wire:model.live="inStockOnly" class="w-4 h-4 accent-[#164B35] rounded">
            </label>
        </aside>

        {{-- Right Product Grid --}}
        <div class="lg:col-span-9">
            @if($activeFilterCount > 0)
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    @if($collection !== '')
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#164B35]/10 text-[#164B35] text-xs font-semibold">
                            {{ $collectionTitles[$collection][$isEn ? 'en' : 'bn'] ?? $collection }}
                            <button type="button" wire:click="$set('collection', '')" class="hover:text-[#F58232] cursor-pointer">×</button>
                        </span>
                    @endif
                    @if($inStockOnly)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#164B35]/10 text-[#164B35] text-xs font-semibold">
                            {{ $isEn ? 'In-stock only' : 'স্টকে আছে' }}
                            <button type="button" wire:click="$set('inStockOnly', false)" class="hover:text-[#F58232] cursor-pointer">×</button>
                        </span>
                    @endif
                    <button
                        type="button"
                        wire:click="clearFilters"
                        class="text-xs font-semibold text-[#F58232] hover:underline cursor-pointer"
                    >
                        {{ $isEn ? 'Clear all filters' : 'সব ফিল্টার মুছুন' }}
                    </button>
                </div>
            @endif

            @if($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-[#F7F8F6] py-16 px-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center mx-auto mb-3 text-[#777777]">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-[#202820]">
                        {{ $isEn ? 'No matching products found' : 'কোনো পণ্য পাওয়া যায়নি' }}
                    </h3>
                    <p class="text-sm text-[#777777] mt-1">
                        {{ $isEn ? 'Try adjusting or clearing your filters.' : 'অন্য কীওয়ার্ড দিয়ে খুঁজুন অথবা ফিল্টার মুছে ফেলুন।' }}
                    </p>
                    <button
                        type="button"
                        wire:click="clearFilters"
                        class="mt-4 h-10 px-5 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white text-sm font-semibold cursor-pointer"
                    >
                        {{ $isEn ? 'Clear all filters' : 'সব ফিল্টার মুছুন' }}
                    </button>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-3 gap-3 sm:gap-4" wire:loading.class="opacity-60">
                    @foreach($products as $product)
                        <x-product-card :product="$product" wire:key="catalog-product-{{ $product['id'] }}" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile Filter Drawer --}}
    @if($mobileFiltersOpen)
        <div class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
            <div wire:click="$set('mobileFiltersOpen', false)" class="absolute inset-0 bg-black/45"></div>
            <div class="absolute right-0 top-0 bottom-0 w-[86vw] max-w-sm bg-white shadow-2xl flex flex-col">
                <div class="px-4 py-3.5 bg-[#164B35] text-white flex items-center justify-between">
                    <span class="font-bold">{{ $isEn ? 'Filters' : 'ফিল্টারসমূহ' }}</span>
                    <button type="button" wire:click="$set('mobileFiltersOpen', false)" class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-5">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">{{ $isEn ? 'Category' : 'ক্যাটাগরি' }}</label>
                        <select wire:model.live="category" class="w-full h-10 px-3 rounded-lg border border-gray-200 text-sm">
                            <option value="">{{ $isEn ? 'All Categories' : 'সকল ক্যাটাগরি' }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['slug'] }}">{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="text-xs font-bold mb-1.5">{{ $isEn ? 'Price Range (৳)' : 'মূল্য সীমা (৳)' }}</div>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" min="0" wire:model.live.debounce.300ms="minPrice" placeholder="{{ $isEn ? 'Min' : 'সর্বনিম্ন' }}" class="h-10 px-3 rounded-lg border border-gray-200 text-sm">
                            <input type="number" min="0" wire:model.live.debounce.300ms="maxPrice" placeholder="{{ $isEn ? 'Max' : 'সর্বোচ্চ' }}" class="h-10 px-3 rounded-lg border border-gray-200 text-sm">
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-bold mb-1.5">{{ $isEn ? 'Customer Rating' : 'গ্রাহক রেটিং' }}</div>
                        <div class="space-y-2 text-sm">
                            <label class="flex items-center gap-2"><input type="radio" wire:model.live="minRating" value="4.5" class="accent-[#164B35]"> ★ 4.5+</label>
                            <label class="flex items-center gap-2"><input type="radio" wire:model.live="minRating" value="4" class="accent-[#164B35]"> ★ 4.0+</label>
                            <label class="flex items-center gap-2"><input type="radio" wire:model.live="minRating" value="" class="accent-[#164B35]"> {{ $isEn ? 'Any rating' : 'সব রেটিং' }}</label>
                        </div>
                    </div>

                    <label class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-sm font-semibold">{{ $isEn ? 'In-stock only' : 'শুধু স্টকে থাকা পণ্য' }}</span>
                        <input type="checkbox" wire:model.live="inStockOnly" class="w-4 h-4 accent-[#164B35]">
                    </label>
                </div>

                <div class="p-4 border-t border-gray-200 grid grid-cols-2 gap-2.5 bg-[#F7F8F6]">
                    <button type="button" wire:click="clearFilters" class="h-10 rounded-xl border border-gray-300 bg-white text-sm font-semibold">
                        {{ $isEn ? 'Clear All' : 'সব মুছুন' }}
                    </button>
                    <button type="button" wire:click="$set('mobileFiltersOpen', false)" class="h-10 rounded-xl bg-[#164B35] text-white text-sm font-semibold">
                        {{ $isEn ? 'Show' : 'দেখুন' }} ({{ $products->count() }})
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
