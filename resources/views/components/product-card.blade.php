@props(['product'])

@php
    $isEn = app()->getLocale() === 'en';
    $title = \App\Support\DemoCatalog::localizedName($product);
    $productUrl = route('products.show', $product['slug']);
    $inStock = (bool) ($product['in_stock'] ?? true);
    $discount = (int) ($product['discount_percent'] ?? 0);
@endphp

<article class="group bg-white rounded-xl border border-gray-200/85 overflow-hidden flex flex-col hover:border-[#164B35]/35 hover:shadow-[0_10px_28px_-12px_rgba(22,75,53,0.18)] transition-all duration-200 h-full">
    {{-- Product Image Frame --}}
    <div class="relative aspect-square bg-[#F7F8F6] overflow-hidden">
        <a href="{{ $productUrl }}" class="block w-full h-full" aria-label="{{ $title }}">
            <img
                src="{{ asset($product['image']) }}"
                alt="{{ $title }}"
                loading="lazy"
                width="480"
                height="480"
                class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-300"
            >
        </a>

        {{-- Discount Badge --}}
        @if($discount > 0)
            <span class="absolute top-2.5 left-2.5 inline-flex items-center px-2 py-0.5 rounded-md bg-[#F58232] text-white text-[11px] font-bold shadow-xs">
                -{{ $discount }}%
            </span>
        @endif

        @if(!$inStock)
            <span class="absolute inset-x-2.5 bottom-2.5 text-center py-1 rounded-md bg-[#202820]/80 text-white text-[11px] font-semibold">
                {{ $isEn ? 'Out of Stock' : 'স্টক শেষ' }}
            </span>
        @endif

        {{-- Wishlist Toggle --}}
        <button
            type="button"
            @click="window.dreamBazarToggleWishlist({{ (int) $product['id'] }})"
            class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/95 backdrop-blur border border-gray-200 flex items-center justify-center shadow-xs hover:scale-105 transition-all cursor-pointer"
            :class="isWishlisted({{ (int) $product['id'] }}) ? 'text-red-500 border-red-200' : 'text-gray-500 hover:text-red-500'"
            :aria-pressed="isWishlisted({{ (int) $product['id'] }})"
            aria-label="{{ $isEn ? 'Toggle wishlist' : 'উইশলিস্টে যোগ বা সরান' }}"
            title="{{ $isEn ? 'Wishlist' : 'উইশলিস্ট' }}"
            data-testid="wishlist-btn-{{ (int) $product['id'] }}"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" :fill="isWishlisted({{ (int) $product['id'] }}) ? 'currentColor' : 'none'" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
        </button>
    </div>

    {{-- Card Content --}}
    <div class="p-3 sm:p-3.5 flex flex-col flex-1 gap-2">
        <a
            href="{{ $productUrl }}"
            class="text-[13.5px] sm:text-sm font-semibold text-[#202820] hover:text-[#164B35] leading-snug line-clamp-2 min-h-[2.45rem] transition-colors"
        >
            {{ $title }}
        </a>

        {{-- Price Row --}}
        <div class="flex items-baseline flex-wrap gap-x-2 gap-y-0.5">
            <span class="text-base sm:text-[17px] font-bold text-[#164B35]">
                {{ \App\Support\DemoCatalog::formatBdt($product['price']) }}
            </span>
            @if(($product['old_price'] ?? 0) > $product['price'])
                <span class="text-xs text-[#777777] line-through">
                    {{ \App\Support\DemoCatalog::formatBdt($product['old_price']) }}
                </span>
            @endif
        </div>

        {{-- Sold Count + Rating --}}
        <div class="flex items-center justify-between text-[11px] sm:text-xs text-[#777777]">
            <span class="inline-flex items-center gap-1">
                <i data-lucide="shopping-bag" class="w-3 h-3 text-[#164B35]/70"></i>
                <span>{{ number_format((int) $product['sold']) }} {{ $isEn ? 'sold' : 'টি বিক্রি' }}</span>
            </span>
            <span class="inline-flex items-center gap-0.5 font-medium text-[#202820]">
                <svg class="w-3.5 h-3.5 text-amber-400 fill-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span>{{ number_format((float) $product['rating'], 1) }}</span>
            </span>
        </div>

        {{-- CTA Buttons --}}
        <div class="mt-auto pt-1.5 grid grid-cols-1 gap-1.5">
            <button
                type="button"
                @if($inStock)
                    @click="$dispatch('open-quick-order', { productId: {{ (int) $product['id'] }}, qty: 1 })"
                @else
                    disabled
                @endif
                class="w-full h-9 rounded-lg text-xs sm:text-[13px] font-semibold flex items-center justify-center gap-1.5 transition-colors {{ $inStock ? 'bg-[#F58232] hover:bg-[#DE6F22] text-white cursor-pointer' : 'bg-gray-200 text-gray-500 cursor-not-allowed' }}"
                data-testid="order-now-{{ (int) $product['id'] }}"
            >
                <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                <span>{{ $isEn ? 'Order Now' : 'অর্ডার করুন' }}</span>
            </button>
            <button
                type="button"
                @if($inStock)
                    @click="$dispatch('add-to-cart', { productId: {{ (int) $product['id'] }}, qty: 1, openDrawer: false })"
                @else
                    disabled
                @endif
                class="w-full h-8.5 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 border transition-colors {{ $inStock ? 'border-[#164B35]/25 bg-[#F7F8F6] hover:bg-[#164B35] text-[#164B35] hover:text-white cursor-pointer' : 'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                data-testid="add-to-cart-{{ (int) $product['id'] }}"
            >
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>{{ $isEn ? 'Add to Cart' : 'কার্টে যোগ করুন' }}</span>
            </button>
        </div>
    </div>
</article>
