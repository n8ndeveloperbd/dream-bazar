@php
    $isEn = app()->getLocale() === 'en';
    $categories = \App\Services\StorefrontCatalogService::categories();
    $mainCats = array_slice($categories, 0, 5);
    $otherCats = array_slice($categories, 5);
    $brand = \App\Services\StoreSettingsService::brand();
@endphp
{{-- Full-width Dark Green Category Navigation Bar --}}
<nav class="hidden lg:block bg-[#164B35] text-white border-b border-[#103A2A]" aria-label="Main Categories">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-11 text-[13.5px] font-medium">
            <div class="flex items-center gap-1">
                <a
                    href="{{ route('products.index') }}"
                    class="flex items-center gap-2 px-3.5 h-11 bg-[#103A2A] hover:bg-[#0d2f22] transition-colors font-semibold"
                >
                    <i data-lucide="layout-grid" class="w-4 h-4 text-[#F58232]"></i>
                    <span>{{ $isEn ? 'All Products' : 'সকল পণ্য' }}</span>
                </a>

                @foreach($mainCats as $cat)
                    <a
                        href="{{ route('products.index', ['category' => $cat['slug']]) }}"
                        class="px-3 h-11 flex items-center gap-1.5 hover:bg-white/10 transition-colors whitespace-nowrap"
                    >
                        <span>{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}</span>
                    </a>
                @endforeach

                {{-- Other Categories Dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="px-3 h-11 flex items-center gap-1 hover:bg-white/10 transition-colors whitespace-nowrap cursor-pointer"
                        aria-haspopup="true"
                        :aria-expanded="open"
                    >
                        <span>{{ $isEn ? 'Other Categories' : 'অন্যান্য ক্যাটাগরি' }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-120"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        x-cloak
                        class="absolute left-0 top-full w-60 bg-white text-[#202820] rounded-b-xl shadow-xl border border-gray-200 py-2 z-50"
                    >
                        @foreach($otherCats as $cat)
                            <a
                                href="{{ route('products.index', ['category' => $cat['slug']]) }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-[#F7F8F6] hover:text-[#164B35] transition-colors"
                            >
                                <img src="{{ asset($cat['image']) }}" alt="" class="w-7 h-7 rounded-md object-cover bg-[#F7F8F6] shrink-0">
                                <span class="font-medium">{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Hot Deals Highlight --}}
            <a
                href="{{ route('products.index', ['collection' => 'special']) }}"
                class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F58232] hover:bg-[#DE6F22] text-white text-xs font-bold tracking-wide transition-colors shadow-xs"
            >
                <i data-lucide="flame" class="w-3.5 h-3.5"></i>
                <span>{{ $isEn ? 'Hot Deals' : 'হট ডিলস' }}</span>
            </a>
        </div>
    </div>
</nav>

{{-- Accessible Mobile Slide-out Category Menu --}}
<div
    x-show="mobileMenuOpen"
    x-cloak
    class="fixed inset-0 z-50 lg:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $isEn ? 'Category Menu' : 'ক্যাটাগরি মেনু' }}"
>
    <div
        x-show="mobileMenuOpen"
        x-transition.opacity
        @click="mobileMenuOpen = false"
        class="absolute inset-0 bg-black/45 backdrop-blur-[1px]"
    ></div>

    <aside
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="relative w-[84vw] max-w-xs h-full bg-white shadow-2xl flex flex-col"
    >
        <div class="bg-[#164B35] text-white px-4 py-4 flex items-center justify-between">
            <div class="font-bold text-base">Dream <span class="text-[#F58232]">Bazar</span></div>
            <button
                type="button"
                @click="mobileMenuOpen = false"
                class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center hover:bg-white/20"
                aria-label="{{ $isEn ? 'Close menu' : 'মেনু বন্ধ করুন' }}"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto divide-y divide-gray-100">
            {{-- Quick Language Switch --}}
            <div class="px-4 py-3 flex items-center justify-between bg-[#F7F8F6]">
                <span class="text-xs font-semibold text-[#777777]">{{ $isEn ? 'Language' : 'ভাষা' }}</span>
                <div class="flex items-center gap-1 rounded-lg bg-white border border-gray-200 p-0.5 text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2.5 py-1 rounded {{ !$isEn ? 'bg-[#164B35] text-white' : 'text-[#202820]' }}">বাংলা</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded {{ $isEn ? 'bg-[#164B35] text-white' : 'text-[#202820]' }}">English</a>
                </div>
            </div>

            <div class="py-2">
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-[#164B35] hover:bg-[#F7F8F6]">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    <span>{{ $isEn ? 'All Products' : 'সকল পণ্য' }}</span>
                </a>
                <a href="{{ route('products.index', ['collection' => 'special']) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-[#F58232] hover:bg-[#F7F8F6]">
                    <i data-lucide="flame" class="w-4 h-4"></i>
                    <span>{{ $isEn ? 'Hot Deals' : 'হট ডিলস' }}</span>
                </a>
            </div>

            <div class="py-2">
                <div class="px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider text-[#777777]">
                    {{ $isEn ? 'Categories' : 'ক্যাটাগরি' }}
                </div>
                @foreach($categories as $cat)
                    <a
                        href="{{ route('products.index', ['category' => $cat['slug']]) }}"
                        class="flex items-center justify-between px-4 py-2.5 text-sm text-[#202820] hover:bg-[#F7F8F6]"
                    >
                        <span class="flex items-center gap-3">
                            <img src="{{ asset($cat['image']) }}" alt="" class="w-7 h-7 rounded-md object-cover bg-[#F7F8F6]">
                            <span>{{ $isEn ? $cat['name_en'] : $cat['name_bn'] }}</span>
                        </span>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                    </a>
                @endforeach
            </div>

            <div class="py-2">
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#202820] hover:bg-[#F7F8F6]">
                    <i data-lucide="heart" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'Wishlist' : 'উইশলিস্ট' }}</span>
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#202820] hover:bg-[#F7F8F6]">
                    <i data-lucide="package" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'My Orders' : 'আমার অর্ডার' }}</span>
                </a>
                <a href="{{ route('orders.track') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#202820] hover:bg-[#F7F8F6]">
                    <i data-lucide="map-pin" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'Track Order' : 'অর্ডার ট্র্যাক' }}</span>
                </a>
                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#202820] hover:bg-[#F7F8F6]">
                    <i data-lucide="user" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'My Account / Login' : 'আমার অ্যাকাউন্ট / লগইন' }}</span>
                </a>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 bg-[#F7F8F6]">
            <a
                href="tel:{{ $brand['phone_tel'] }}"
                class="w-full h-10 rounded-xl bg-[#164B35] text-white text-sm font-semibold flex items-center justify-center gap-2"
            >
                <i data-lucide="phone-call" class="w-4 h-4"></i>
                <span>{{ $brand['phone'] }}</span>
            </a>
        </div>
    </aside>
</div>
