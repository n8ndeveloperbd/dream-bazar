@php
    $isEn = app()->getLocale() === 'en';
    $brand = \App\Services\StoreSettingsService::brand();
    $themeColors = \App\Services\StoreSettingsService::colors();
    $wishlistIds = \App\Support\StorefrontSession::wishlist();
    $cartCount = \App\Support\StorefrontSession::cartCount();
    $defaultSeoTitle = \App\Services\StoreSettingsService::seoTitle($isEn ? $brand['name'].' — Trusted Online Shopping in Bangladesh' : $brand['name_bn'].' — বাংলাদেশের বিশ্বস্ত অনলাইন শপ');
    $defaultSeoDesc = \App\Services\StoreSettingsService::seoDescription($isEn ? $brand['tagline_en'] : $brand['tagline_bn']);
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'bn' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="wishlist-toggle-url" content="{{ route('wishlist.toggle') }}">
    <title>@yield('title', $defaultSeoTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultSeoDesc)">
    @if(!empty($brand['favicon_url']))
        <link rel="icon" href="{{ asset($brand['favicon_url']) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-brand-green: {{ $themeColors['primary'] }};
            --color-brand-green-dark: {{ $themeColors['primary_dark'] }};
            --color-brand-orange: {{ $themeColors['accent'] }};
        }
    </style>
</head>
<body
    class="min-h-screen flex flex-col bg-white text-[#202820] antialiased"
    x-data="{
        mobileMenuOpen: false,
        mobileSearchOpen: false,
        cartCount: {{ $cartCount }},
        wishlistCount: {{ count($wishlistIds) }},
        wishlistIds: @js($wishlistIds),
        toasts: [],
        addToast(message, type = 'success') {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, type });
            setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 3200);
        },
        isWishlisted(productId) {
            return this.wishlistIds.includes(Number(productId));
        }
    }"
    @cart-updated.window="cartCount = $event.detail.count ?? $event.detail[0]?.count ?? cartCount"
    @wishlist-updated.window="wishlistCount = $event.detail.count; wishlistIds = $event.detail.wishlist"
    @toast.window="addToast($event.detail.message ?? $event.detail[0]?.message ?? '', $event.detail.type ?? $event.detail[0]?.type ?? 'success')"
    @keydown.escape.window="mobileMenuOpen = false; mobileSearchOpen = false"
>
    <x-announcement-bar />
    <x-header />
    <x-category-nav />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    {{-- Global Interactive Livewire Components --}}
    <livewire:cart-drawer />
    <livewire:quick-order-modal />

    {{-- Floating Toast Notifications --}}
    <div
        class="fixed bottom-4 right-4 z-[80] flex flex-col gap-2 max-w-[90vw] sm:max-w-sm pointer-events-none"
        aria-live="polite"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0 translate-y-2"
                class="pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium"
                :class="toast.type === 'error'
                    ? 'bg-red-50 border-red-200 text-red-800'
                    : (toast.type === 'info' ? 'bg-[#F7F8F6] border-[#d7ddd6] text-[#202820]' : 'bg-[#103A2A] border-[#164B35] text-white')"
            >
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
