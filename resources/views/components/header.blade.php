@php
    $isEn = app()->getLocale() === 'en';
    $brand = \App\Services\StoreSettingsService::brand();
@endphp
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-200/80 shadow-[0_1px_3px_rgba(16,58,42,0.05)]">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-[74px] flex items-center justify-between gap-2 sm:gap-5">
            {{-- Left: Mobile Menu + Logo --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <button
                    type="button"
                    @click="mobileMenuOpen = true"
                    class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-[#202820] hover:bg-[#F7F8F6] transition-colors"
                    aria-label="{{ $isEn ? 'Open menu' : 'মেনু খুলুন' }}"
                    title="{{ $isEn ? 'Menu' : 'মেনু' }}"
                >
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0" aria-label="{{ $brand['name'] }} Home">
                    @if(!empty($brand['logo_url']))
                        <img src="{{ asset($brand['logo_url']) }}" alt="{{ $brand['name'] }}" class="h-9 sm:h-10 w-auto object-contain rounded-lg">
                    @else
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#164B35] flex items-center justify-center shadow-sm group-hover:bg-[#103A2A] transition-colors">
                            <svg viewBox="0 0 32 32" class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" aria-hidden="true">
                                <path d="M6 12.5C6 11.67 6.67 11 7.5 11H24.5C25.33 11 26 11.67 26 12.5L24.4 25C24.28 26.14 23.32 27 22.17 27H9.83C8.68 27 7.72 26.14 7.6 25L6 12.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M11 11V9C11 6.24 13.24 4 16 4C18.76 4 21 6.24 21 9V11" stroke="#F58232" stroke-width="2.2" stroke-linecap="round"/>
                                <circle cx="16" cy="19" r="2.2" fill="#F58232"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <div class="text-base sm:text-xl font-bold tracking-tight text-[#164B35]">
                                Dream <span class="text-[#F58232]">Bazar</span>
                            </div>
                            <div class="hidden sm:block text-[11px] font-medium text-[#777777] -mt-0.5">
                                {{ $isEn ? 'Trusted Online Shop' : 'বিশ্বস্ত অনলাইন শপ' }}
                            </div>
                        </div>
                    @endif
                </a>
            </div>

            {{-- Center: Large Product Search (Desktop/Tablet) --}}
            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl" role="search">
                <div class="relative flex w-full">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="{{ $isEn ? 'Search for your favorite products...' : 'আপনার পছন্দের পণ্য খুঁজুন...' }}"
                        class="w-full h-11 pl-4 pr-14 rounded-xl bg-[#F7F8F6] border border-gray-200 text-sm text-[#202820] placeholder-[#777777] focus:outline-none focus:bg-white focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15 transition-all"
                        aria-label="{{ $isEn ? 'Search products' : 'পণ্য খুঁজুন' }}"
                    >
                    <button
                        type="submit"
                        class="absolute right-1.5 top-1.5 bottom-1.5 px-3.5 rounded-lg bg-[#F58232] hover:bg-[#DE6F22] text-white flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="{{ $isEn ? 'Submit search' : 'সার্চ করুন' }}"
                        title="{{ $isEn ? 'Search' : 'সার্চ' }}"
                    >
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            {{-- Right: Actions --}}
            <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                {{-- Mobile search toggle --}}
                <button
                    type="button"
                    @click="mobileSearchOpen = !mobileSearchOpen"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-[#202820] hover:bg-[#F7F8F6] transition-colors"
                    aria-label="{{ $isEn ? 'Toggle search' : 'সার্চ খুলুন' }}"
                    title="{{ $isEn ? 'Search' : 'সার্চ' }}"
                >
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                {{-- Language Switcher --}}
                <div class="hidden sm:flex items-center rounded-lg border border-gray-200 bg-[#F7F8F6] p-0.5 text-xs font-semibold" role="group" aria-label="{{ $isEn ? 'Language switcher' : 'ভাষা পরিবর্তন' }}">
                    <a
                        href="{{ route('lang.switch', 'bn') }}"
                        class="px-2 py-1 rounded-md transition-colors {{ !$isEn ? 'bg-[#164B35] text-white shadow-xs' : 'text-[#202820] hover:text-[#164B35]' }}"
                        title="বাংলা"
                    >বাংলা</a>
                    <a
                        href="{{ route('lang.switch', 'en') }}"
                        class="px-2 py-1 rounded-md transition-colors {{ $isEn ? 'bg-[#164B35] text-white shadow-xs' : 'text-[#202820] hover:text-[#164B35]' }}"
                        title="English"
                    >EN</a>
                </div>

                {{-- Wishlist --}}
                <a
                    href="{{ route('wishlist.index') }}"
                    class="relative hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-xl text-[#202820] hover:bg-[#F7F8F6] hover:text-[#164B35] transition-colors"
                    title="{{ $isEn ? 'Wishlist' : 'উইশলিস্ট' }}"
                    aria-label="{{ $isEn ? 'Wishlist' : 'উইশলিস্ট' }}"
                >
                    <i data-lucide="heart" class="w-5 h-5"></i>
                    <span
                        x-show="wishlistCount > 0"
                        x-text="wishlistCount"
                        x-cloak
                        class="absolute top-1 right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#164B35] text-white text-[10px] font-bold flex items-center justify-center leading-none"
                    ></span>
                </a>

                {{-- My Account --}}
                <a
                    href="{{ route('login') }}"
                    class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-xl text-[#202820] hover:bg-[#F7F8F6] hover:text-[#164B35] transition-colors"
                    title="{{ $isEn ? 'My Account' : 'আমার অ্যাকাউন্ট' }}"
                    aria-label="{{ $isEn ? 'My Account' : 'আমার অ্যাকাউন্ট' }}"
                >
                    <i data-lucide="user" class="w-5 h-5"></i>
                </a>

                {{-- My Orders --}}
                <a
                    href="{{ route('orders.index') }}"
                    class="hidden md:inline-flex items-center justify-center w-10 h-10 rounded-xl text-[#202820] hover:bg-[#F7F8F6] hover:text-[#164B35] transition-colors"
                    title="{{ $isEn ? 'My Orders' : 'আমার অর্ডার' }}"
                    aria-label="{{ $isEn ? 'My Orders' : 'আমার অর্ডার' }}"
                >
                    <i data-lucide="package" class="w-5 h-5"></i>
                </a>

                {{-- Cart Drawer Button --}}
                <button
                    type="button"
                    @click="$dispatch('open-cart')"
                    class="relative inline-flex items-center justify-center gap-1.5 h-9 sm:h-10 px-2.5 sm:px-3 rounded-xl bg-[#F7F8F6] hover:bg-[#164B35] text-[#164B35] hover:text-white border border-gray-200 hover:border-[#164B35] transition-all cursor-pointer"
                    title="{{ $isEn ? 'Shopping Cart' : 'শপিং কার্ট' }}"
                    aria-label="{{ $isEn ? 'Shopping Cart' : 'শপিং কার্ট' }}"
                    data-testid="header-cart-btn"
                >
                    <i data-lucide="shopping-cart" class="w-[18px] h-[18px]"></i>
                    <span class="hidden xl:inline text-xs font-semibold">{{ $isEn ? 'Cart' : 'কার্ট' }}</span>
                    <span
                        x-text="cartCount"
                        class="min-w-[19px] h-[19px] px-1 rounded-full bg-[#F58232] text-white text-[10px] font-bold flex items-center justify-center leading-none"
                        data-testid="header-cart-count"
                    >0</span>
                </button>

                {{-- Phone Ordering Contact --}}
                <a
                    href="tel:{{ $brand['phone_tel'] }}"
                    class="hidden xl:flex items-center gap-2 pl-2 ml-1 border-l border-gray-200 hover:opacity-85 transition-opacity"
                    title="{{ $isEn ? 'Call to Order' : 'ফোনে অর্ডার করুন' }}"
                >
                    <div class="w-9 h-9 rounded-full bg-[#F58232]/12 text-[#F58232] flex items-center justify-center">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="text-[10px] font-medium text-[#777777]">{{ $isEn ? 'Call to Order' : 'ফোনে অর্ডার' }}</div>
                        <div class="text-xs font-bold text-[#202820]">{{ $brand['phone'] }}</div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Expandable Mobile Search --}}
        <div
            x-show="mobileSearchOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 -translate-y-2"
            x-cloak
            class="md:hidden pb-3"
        >
            <form action="{{ route('products.index') }}" method="GET" class="relative flex" role="search">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ $isEn ? 'Search for your favorite products...' : 'আপনার পছন্দের পণ্য খুঁজুন...' }}"
                    class="w-full h-10 pl-3.5 pr-12 rounded-xl bg-[#F7F8F6] border border-gray-200 text-sm text-[#202820] focus:outline-none focus:bg-white focus:border-[#164B35]"
                >
                <button
                    type="submit"
                    class="absolute right-1 top-1 bottom-1 px-3 rounded-lg bg-[#F58232] text-white flex items-center justify-center"
                    aria-label="{{ $isEn ? 'Submit search' : 'সার্চ করুন' }}"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</header>
