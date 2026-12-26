@php
    $isEn = app()->getLocale() === 'en';
    $user = auth()->user();
    $pendingOrderBadge = \App\Models\Order::whereIn('status', ['pending', 'confirmed'])->count();

    $navItems = [
        ['key' => 'dashboard', 'label' => $isEn ? 'Dashboard' : 'ড্যাশবোর্ড', 'icon' => 'layout-grid', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'perm' => 'dashboard.view', 'children' => []],
        ['key' => 'orders', 'label' => $isEn ? 'Orders' : 'অর্ডারসমূহ', 'icon' => 'package', 'route' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*'), 'perm' => 'orders.view', 'badge' => $pendingOrderBadge, 'children' => [
            ['label' => 'All orders', 'url' => route('admin.orders.index', ['tab' => 'all'])],
            ['label' => 'Pending (new)', 'url' => route('admin.orders.index', ['tab' => 'pending'])],
            ['label' => 'Incomplete orders', 'url' => route('admin.orders.index', ['tab' => 'incomplete'])],
            ['label' => 'Confirmed', 'url' => route('admin.orders.index', ['tab' => 'confirmed'])],
            ['label' => 'Processing', 'url' => route('admin.orders.index', ['tab' => 'processing'])],
            ['label' => 'With courier', 'url' => route('admin.orders.index', ['tab' => 'with_courier'])],
            ['label' => 'Delivered', 'url' => route('admin.orders.index', ['tab' => 'delivered'])],
            ['label' => 'Payments to verify', 'url' => route('admin.orders.index', ['tab' => 'payments_to_verify'])],
            ['label' => 'On hold', 'url' => route('admin.orders.index', ['tab' => 'on_hold'])],
            ['label' => 'Cancelled', 'url' => route('admin.orders.index', ['tab' => 'cancelled'])],
            ['label' => 'Returned', 'url' => route('admin.orders.index', ['tab' => 'returned'])],
        ]],
        ['key' => 'order-guard', 'label' => $isEn ? 'Order Guard' : 'অর্ডার গার্ড', 'icon' => 'shield-check', 'route' => route('admin.order-guard.index'), 'active' => request()->routeIs('admin.order-guard.*'), 'perm' => 'order-guard.manage', 'children' => [
            ['label' => 'Guard dashboard', 'url' => route('admin.order-guard.index', ['tab' => 'dashboard'])],
            ['label' => 'Order limit & duplicates', 'url' => route('admin.order-guard.index', ['tab' => 'limits'])],
            ['label' => 'Fraud & bot block', 'url' => route('admin.order-guard.index', ['tab' => 'fraud'])],
            ['label' => 'IP / number block', 'url' => route('admin.order-guard.index', ['tab' => 'blocks'])],
            ['label' => 'Auto call (AI)', 'url' => route('admin.order-guard.index', ['tab' => 'auto-call'])],
        ]],
        ['key' => 'fraud-checker', 'label' => $isEn ? 'Fraud checker' : 'ফ্রড চেকার', 'icon' => 'search', 'route' => route('admin.fraud-checker.index'), 'active' => request()->routeIs('admin.fraud-checker.*'), 'perm' => 'fraud.check', 'children' => [
            ['label' => 'Check a number', 'url' => route('admin.fraud-checker.index', ['tab' => 'check'])],
            ['label' => 'Auto hold', 'url' => route('admin.fraud-checker.index', ['tab' => 'auto-hold'])],
            ['label' => 'API setup', 'url' => route('admin.fraud-checker.index', ['tab' => 'api-setup'])],
        ]],
        ['key' => 'purchases', 'label' => $isEn ? 'Purchases & suppliers' : 'পারচেজ ও সাপ্লায়ার', 'icon' => 'boxes', 'route' => route('admin.purchases.index'), 'active' => request()->routeIs('admin.purchases.*'), 'perm' => 'purchases.manage', 'children' => [
            ['label' => 'Purchases', 'url' => route('admin.purchases.index', ['tab' => 'list'])],
            ['label' => 'New purchase', 'url' => route('admin.purchases.index', ['tab' => 'new'])],
            ['label' => 'Suppliers', 'url' => route('admin.purchases.index', ['tab' => 'suppliers'])],
            ['label' => 'Stock in / out', 'url' => route('admin.purchases.index', ['tab' => 'stock'])],
        ]],
        ['key' => 'sales-booster', 'label' => $isEn ? 'Sales booster' : 'সেলস বুস্টার', 'icon' => 'zap', 'route' => route('admin.sales-booster.index'), 'active' => request()->routeIs('admin.sales-booster.*'), 'perm' => 'sales-booster.manage', 'children' => [
            ['label' => 'Order bump', 'url' => route('admin.sales-booster.index', ['tab' => 'order-bump'])],
            ['label' => 'Combo offer', 'url' => route('admin.sales-booster.index', ['tab' => 'combo-offer'])],
            ['label' => 'Free delivery', 'url' => route('admin.sales-booster.index', ['tab' => 'free-delivery'])],
        ]],
        ['key' => 'couriers', 'label' => $isEn ? 'Courier' : 'কুরিয়ার', 'icon' => 'truck', 'route' => route('admin.couriers.index'), 'active' => request()->routeIs('admin.couriers.*'), 'perm' => 'courier.manage', 'children' => [
            ['label' => 'Steadfast', 'url' => route('admin.couriers.index', ['tab' => 'steadfast'])],
            ['label' => 'Pathao', 'url' => route('admin.couriers.index', ['tab' => 'pathao'])],
        ]],
        ['key' => 'products', 'label' => $isEn ? 'Products & stock' : 'পণ্য ও স্টক', 'icon' => 'tag', 'route' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*'), 'perm' => 'products.view', 'children' => [
            ['label' => 'All products', 'url' => route('admin.products.index', ['tab' => 'all'])],
            ['label' => 'Add product', 'url' => route('admin.products.index', ['tab' => 'add'])],
            ['label' => 'Categories', 'url' => route('admin.products.index', ['tab' => 'categories'])],
            ['label' => 'Sub-category', 'url' => route('admin.products.index', ['tab' => 'subcategories'])],
            ['label' => 'Child category', 'url' => route('admin.products.index', ['tab' => 'child-categories'])],
            ['label' => 'Brand', 'url' => route('admin.products.index', ['tab' => 'brands'])],
            ['label' => 'Colour', 'url' => route('admin.products.index', ['tab' => 'colors'])],
            ['label' => 'Size', 'url' => route('admin.products.index', ['tab' => 'sizes'])],
            ['label' => 'Reviews', 'url' => route('admin.products.index', ['tab' => 'reviews'])],
        ]],
        ['key' => 'users', 'label' => $isEn ? 'Users' : 'ইউজার ও রোল', 'icon' => 'users', 'route' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'perm' => 'users.manage', 'children' => [
            ['label' => 'Users', 'url' => route('admin.users.index', ['tab' => 'users'])],
            ['label' => 'Role', 'url' => route('admin.users.index', ['tab' => 'roles'])],
            ['label' => 'Permissions', 'url' => route('admin.users.index', ['tab' => 'permissions'])],
            ['label' => 'Customers', 'url' => route('admin.users.index', ['tab' => 'customers'])],
        ]],
        ['key' => 'marketing', 'label' => $isEn ? 'Marketing' : 'মার্কেটিং', 'icon' => 'gift', 'route' => route('admin.marketing.index'), 'active' => request()->routeIs('admin.marketing.*'), 'perm' => 'marketing.manage', 'children' => [
            ['label' => 'Coupons', 'url' => route('admin.marketing.index', ['tab' => 'coupons'])],
            ['label' => 'Banners (slider)', 'url' => route('admin.marketing.index', ['tab' => 'banners'])],
            ['label' => 'Landing pages', 'url' => route('admin.marketing.index', ['tab' => 'landing-pages'])],
            ['label' => 'Popup offer', 'url' => route('admin.marketing.index', ['tab' => 'popup-offers'])],
            ['label' => 'SMS campaigns', 'url' => route('admin.marketing.index', ['tab' => 'sms-campaigns'])],
        ]],
        ['key' => 'tracking', 'label' => $isEn ? 'Tracking' : 'ট্র্যাকিং', 'icon' => 'bar-chart-3', 'route' => route('admin.tracking.index'), 'active' => request()->routeIs('admin.tracking.*'), 'perm' => 'tracking.manage', 'children' => [
            ['label' => 'Facebook Pixel & API', 'url' => route('admin.tracking.index', ['tab' => 'facebook'])],
            ['label' => 'TikTok Pixel & API', 'url' => route('admin.tracking.index', ['tab' => 'tiktok'])],
            ['label' => 'Google Analytics', 'url' => route('admin.tracking.index', ['tab' => 'analytics'])],
            ['label' => 'Other code', 'url' => route('admin.tracking.index', ['tab' => 'other'])],
        ]],
        ['key' => 'reports', 'label' => $isEn ? 'Reports & accounts' : 'রিপোর্টস ও অ্যাকাউন্টস', 'icon' => 'wallet', 'route' => route('admin.reports.index'), 'active' => request()->routeIs('admin.reports.*'), 'perm' => 'reports.view', 'children' => [
            ['label' => 'Analytics (visitors)', 'url' => route('admin.reports.index', ['tab' => 'analytics'])],
            ['label' => 'Profit dashboard', 'url' => route('admin.reports.index', ['tab' => 'profit'])],
            ['label' => 'Returns / RTO', 'url' => route('admin.reports.index', ['tab' => 'returns'])],
            ['label' => 'Staff performance', 'url' => route('admin.reports.index', ['tab' => 'staff'])],
            ['label' => 'Reports & P/L', 'url' => route('admin.reports.index', ['tab' => 'pnl'])],
            ['label' => 'Expenses & income', 'url' => route('admin.reports.index', ['tab' => 'expenses'])],
        ]],
        ['key' => 'comms', 'label' => $isEn ? 'SMS & email' : 'এসএমএস ও ইমেইল', 'icon' => 'message-circle', 'route' => route('admin.comms.index'), 'active' => request()->routeIs('admin.comms.*'), 'perm' => 'comms.manage', 'children' => [
            ['label' => 'SMS gateway', 'url' => route('admin.comms.index', ['tab' => 'sms'])],
            ['label' => 'Email (SMTP)', 'url' => route('admin.comms.index', ['tab' => 'smtp'])],
            ['label' => 'Telegram report', 'url' => route('admin.comms.index', ['tab' => 'telegram'])],
        ]],
        ['key' => 'settings', 'label' => $isEn ? 'Store setup' : 'স্টোর সেটআপ', 'icon' => 'settings', 'route' => route('admin.settings.index'), 'active' => request()->routeIs('admin.settings.*') || request()->routeIs('admin.homepage-sections.*'), 'perm' => 'settings.manage', 'children' => [
            ['label' => 'General & design', 'url' => route('admin.settings.index', ['tab' => 'general'])],
            ['label' => 'Branding & announcement', 'url' => route('admin.settings.index', ['tab' => 'branding'])],
            ['label' => 'Homepage sections', 'url' => route('admin.homepage-sections.index')],
            ['label' => 'Footer content', 'url' => route('admin.settings.index', ['tab' => 'footer'])],
            ['label' => 'Delivery charge', 'url' => route('admin.settings.index', ['tab' => 'delivery-charge'])],
            ['label' => 'Delivery zones', 'url' => route('admin.settings.index', ['tab' => 'delivery-zones'])],
            ['label' => 'Payment', 'url' => route('admin.settings.index', ['tab' => 'payment'])],
            ['label' => 'Orders & stock', 'url' => route('admin.settings.index', ['tab' => 'orders-stock'])],
            ['label' => 'Login & maintenance', 'url' => route('admin.settings.index', ['tab' => 'login-maintenance'])],
            ['label' => 'SEO (Google)', 'url' => route('admin.settings.index', ['tab' => 'seo'])],
            ['label' => 'Social links', 'url' => route('admin.settings.index', ['tab' => 'social'])],
            ['label' => 'Pages (policies)', 'url' => route('admin.settings.index', ['tab' => 'pages'])],
        ]],
        ['key' => 'system', 'label' => $isEn ? 'System' : 'সিস্টেম', 'icon' => 'wrench', 'route' => route('admin.system.index'), 'active' => request()->routeIs('admin.system.*'), 'perm' => 'system.manage', 'children' => [
            ['label' => 'Backup & tools', 'url' => route('admin.system.index', ['tab' => 'backup'])],
            ['label' => 'Logs', 'url' => route('admin.system.index', ['tab' => 'logs'])],
        ]],
    ];
    $userRoleLabel = $user?->roles()->first()?->name ?? 'Administrator';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'bn' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Dream Bazar Admin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-[#F7F8F6] text-[#202820] antialiased"
    x-data="{
        sidebarCollapsed: localStorage.getItem('db_admin_sidebar_collapsed') === 'true',
        mobileSidebarOpen: false,
        notificationsOpen: false,
        profileOpen: false,
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem('db_admin_sidebar_collapsed', this.sidebarCollapsed);
        }
    }"
    @keydown.escape.window="mobileSidebarOpen = false; notificationsOpen = false; profileOpen = false"
>
    <div class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div
            x-show="mobileSidebarOpen"
            x-transition.opacity
            x-cloak
            @click="mobileSidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/45 lg:hidden"
        ></div>

        {{-- Left Sidebar (White Logo Header + Dark Forest-Green Body matching reference layout) --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 lg:sticky lg:top-0 lg:h-screen bg-[#103A2A] text-white flex flex-col shrink-0 transition-all duration-200 select-none"
            :class="[
                mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                sidebarCollapsed ? 'lg:w-[74px] w-60' : 'w-60'
            ]"
            aria-label="Admin Navigation"
        >
            {{-- White Logo Block on top (matches reference screenshot) --}}
            <div class="h-16 px-4 bg-white border-b border-r border-gray-200 flex items-center justify-center lg:justify-between shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-[#164B35] flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 32 32" class="w-5 h-5 text-white" fill="none" aria-hidden="true">
                            <path d="M6 12.5C6 11.67 6.67 11 7.5 11H24.5C25.33 11 26 11.67 26 12.5L24.4 25C24.28 26.14 23.32 27 22.17 27H9.83C8.68 27 7.72 26.14 7.6 25L6 12.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M11 11V9C11 6.24 13.24 4 16 4C18.76 4 21 6.24 21 9V11" stroke="#F58232" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="16" cy="19" r="2.2" fill="#F58232"/>
                        </svg>
                    </div>
                    <span x-show="!sidebarCollapsed" class="text-[17px] font-bold tracking-tight text-[#164B35] truncate">
                        DREAM<span class="text-[#F58232]">BAZAR</span>
                    </span>
                </a>

                <button
                    type="button"
                    @click="mobileSidebarOpen = false"
                    class="lg:hidden absolute right-3 w-7 h-7 rounded-md bg-gray-100 text-[#202820] flex items-center justify-center"
                    aria-label="Close sidebar"
                >
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Menu Links with Expandable Submenus --}}
            <nav class="flex-1 overflow-y-auto py-3 px-2.5 space-y-0.5 no-scrollbar">
                @foreach($navItems as $item)
                    @if($user && $user->hasPermission($item['perm']))
                        @if(empty($item['children']))
                            <a
                                href="{{ $item['route'] }}"
                                title="{{ $item['label'] }}"
                                class="group flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-[13.5px] font-medium transition-colors {{ $item['active'] ? 'text-[#F58232] bg-white/8 font-semibold' : 'text-white/85 hover:text-white hover:bg-white/10' }}"
                            >
                                <span class="flex items-center gap-3 min-w-0">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[#F58232]' : 'text-white/75 group-hover:text-white' }}"></i>
                                    <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                                </span>
                            </a>
                        @else
                            <div x-data="{ open: {{ $item['active'] ? 'true' : 'false' }} }">
                                <button
                                    type="button"
                                    @click="if (sidebarCollapsed) { window.location = '{{ $item['route'] }}'; } else { open = !open; }"
                                    title="{{ $item['label'] }}"
                                    class="w-full group flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-[13.5px] font-medium transition-colors cursor-pointer {{ $item['active'] ? 'text-[#F58232] bg-white/8 font-semibold' : 'text-white/85 hover:text-white hover:bg-white/10' }}"
                                >
                                    <span class="flex items-center gap-3 min-w-0">
                                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[#F58232]' : 'text-white/75 group-hover:text-white' }}"></i>
                                        <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed" class="flex items-center gap-1.5 shrink-0">
                                        @if(!empty($item['badge']) && $item['badge'] > 0)
                                            <span class="min-w-[20px] h-[18px] px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-white/40 transition-transform" :class="open ? 'rotate-90' : ''"></i>
                                    </span>
                                </button>
                                <div x-show="open && !sidebarCollapsed" x-cloak class="mt-0.5 ml-6 pl-3 border-l border-white/15 space-y-0.5 pb-1">
                                    @foreach($item['children'] as $child)
                                        <a href="{{ $child['url'] }}" class="block px-2.5 py-1.5 rounded-md text-xs font-medium text-white/75 hover:text-white hover:bg-white/10 transition-colors">
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                @endforeach
            </nav>

            {{-- Bottom User Card (matches reference screenshot) --}}
            <div class="border-t border-white/10 p-2.5 relative">
                <button
                    type="button"
                    @click="profileOpen = !profileOpen"
                    class="w-full flex items-center justify-between gap-2.5 p-2 rounded-xl hover:bg-white/10 transition-colors cursor-pointer"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#164B35] border border-emerald-400/40 text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                        </div>
                        <div x-show="!sidebarCollapsed" class="text-left min-w-0 leading-tight">
                            <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                            <div class="text-[10.5px] text-white/60 truncate">{{ $userRoleLabel }}</div>
                        </div>
                    </div>
                    <i x-show="!sidebarCollapsed" data-lucide="chevron-up" class="w-3.5 h-3.5 text-white/50 shrink-0"></i>
                </button>
            </div>
        </aside>

        {{-- Right Content Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Bar (matches reference screenshot) --}}
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-gray-200 px-3 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileSidebarOpen = true"
                        class="lg:hidden w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-[#202820]"
                        aria-label="Open menu"
                    >
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>

                    <button
                        type="button"
                        @click="toggleSidebar()"
                        class="hidden lg:inline-flex w-8 h-8 rounded-lg border border-gray-200 items-center justify-center text-[#777777] hover:text-[#202820] hover:bg-[#F7F8F6] cursor-pointer"
                        aria-label="Toggle sidebar"
                    >
                        <i data-lucide="panel-left-close" class="w-4 h-4" x-show="!sidebarCollapsed"></i>
                        <i data-lucide="panel-left-open" class="w-4 h-4" x-show="sidebarCollapsed" x-cloak></i>
                    </button>

                    <h1 class="text-base sm:text-lg font-bold text-[#202820] truncate">
                        @yield('breadcrumb', $isEn ? 'Dashboard' : 'ড্যাশবোর্ড')
                    </h1>
                </div>

                {{-- Right Controls matching reference --}}
                <div class="flex items-center gap-2 shrink-0">
                    {{-- Language Toggle Pill --}}
                    <div class="flex items-center rounded-full border border-gray-200 bg-[#F7F8F6] p-0.5 text-xs font-semibold">
                        <a href="{{ route('lang.switch', 'bn') }}" class="px-2.5 py-1 rounded-full transition-colors {{ !$isEn ? 'bg-white text-[#202820] shadow-xs' : 'text-[#777777]' }}">বাং</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-full transition-colors {{ $isEn ? 'bg-white text-[#202820] shadow-xs' : 'text-[#777777]' }}">EN</a>
                    </div>

                    {{-- View Site Outlined Green Pill --}}
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden sm:inline-flex items-center gap-1.5 h-8 px-3 rounded-full border border-[#164B35]/30 bg-[#164B35]/5 hover:bg-[#164B35] text-[#164B35] hover:text-white text-xs font-semibold transition-colors"
                    >
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        <span>{{ $isEn ? 'View site' : 'সাইট দেখুন' }}</span>
                    </a>

                    {{-- Notifications Bell --}}
                    <div class="relative">
                        <button
                            type="button"
                            @click="notificationsOpen = !notificationsOpen; profileOpen = false"
                            class="relative w-8 h-8 rounded-full border border-gray-200 bg-white hover:bg-[#F7F8F6] flex items-center justify-center cursor-pointer"
                            aria-label="Notifications"
                        >
                            <i data-lucide="bell" class="w-4 h-4 text-[#202820]"></i>
                            @if($pendingOrderBadge > 0)
                                <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500"></span>
                            @endif
                        </button>
                        <div
                            x-show="notificationsOpen"
                            @click.outside="notificationsOpen = false"
                            x-cloak
                            class="absolute right-0 mt-2 w-72 bg-white rounded-2xl border border-gray-200 shadow-xl p-4 z-50 text-xs"
                        >
                            <div class="font-bold text-[#202820] mb-2">{{ $isEn ? 'Notifications' : 'নোটিফিকেশন' }}</div>
                            <div class="p-2.5 rounded-xl bg-[#F7F8F6] text-[#202820]">
                                {{ $pendingOrderBadge }} {{ $isEn ? 'orders waiting to be confirmed.' : 'টি অর্ডার কনফার্মেশনের অপেক্ষায় আছে।' }}
                            </div>
                        </div>
                    </div>

                    {{-- Profile Avatar --}}
                    <div class="relative">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen; notificationsOpen = false"
                            class="w-8 h-8 rounded-full bg-[#164B35] text-white text-xs font-bold flex items-center justify-center cursor-pointer hover:bg-[#103A2A] transition-colors"
                            aria-label="Account menu"
                        >
                            {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                        </button>
                        <div
                            x-show="profileOpen"
                            @click.outside="profileOpen = false"
                            x-cloak
                            class="absolute right-0 mt-2 w-56 bg-white rounded-2xl border border-gray-200 shadow-xl py-2 z-50 text-xs"
                        >
                            <div class="px-4 py-2 border-b border-gray-100">
                                <div class="font-bold text-[#202820] truncate">{{ $user->name }}</div>
                                <div class="text-[#777777] truncate">{{ $user->email }}</div>
                            </div>
                            <form action="{{ route('admin.logout') }}" method="POST" class="p-1.5">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-red-600 hover:bg-red-50 font-semibold cursor-pointer">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>{{ $isEn ? 'Sign Out' : 'লগআউট' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Workspace Content --}}
            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
