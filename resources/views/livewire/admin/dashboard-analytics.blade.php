@php
    $isEn = app()->getLocale() === 'en';
    $presets = [
        'today' => $isEn ? 'Today' : 'আজ',
        '7_days' => $isEn ? '7 days' : '৭ দিন',
        '30_days' => $isEn ? '30 days' : '৩০ দিন',
        'this_month' => $isEn ? 'This month' : 'এই মাস',
        'last_month' => $isEn ? 'Last month' : 'গত মাস',
        'all_time' => $isEn ? 'All time' : 'সব সময়',
    ];
    $circumference = 2 * pi() * 20;
@endphp

<div class="space-y-5">
    {{-- Top Info Banner (matches reference screenshot style) --}}
    @if(app()->environment('local', 'testing'))
        <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-[#fff8e6] border border-[#f2d68a] text-xs font-medium text-[#7a5600]">
            <i data-lucide="eye" class="w-4 h-4 shrink-0 text-[#c98b00]"></i>
            <span>{{ $isEn ? 'Live Local Mode — all analytics metrics below are queried directly from the database.' : 'ডেমো / লোকাল মোড — নিচের সকল রিপোর্ট ও পরিসংখ্যান সরাসরি ডাটাবেজ থেকে দেখানো হচ্ছে।' }}</span>
        </div>
    @endif

    {{-- Date Filter Bar --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach($presets as $key => $label)
                <button
                    type="button"
                    wire:click="applyPreset('{{ $key }}')"
                    class="h-8.5 px-3.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer {{ $preset === $key ? 'bg-[#103A2A] border-[#103A2A] text-white shadow-xs' : 'bg-white border-gray-200 text-[#202820] hover:border-[#164B35]' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <form wire:submit="applyCustomRange" class="flex flex-wrap items-center gap-2">
            <input
                type="date"
                wire:model="startDate"
                class="h-8.5 px-3 rounded-full bg-white border border-gray-200 text-xs font-medium text-[#202820] focus:outline-none focus:border-[#164B35]"
                aria-label="Start date"
            >
            <span class="text-[#777777] text-xs">—</span>
            <input
                type="date"
                wire:model="endDate"
                class="h-8.5 px-3 rounded-full bg-white border border-gray-200 text-xs font-medium text-[#202820] focus:outline-none focus:border-[#164B35]"
                aria-label="End date"
            >
            <button
                type="submit"
                class="h-8.5 px-4 rounded-full bg-[#103A2A] hover:bg-[#164B35] text-white text-xs font-bold transition-colors cursor-pointer"
            >
                {{ $isEn ? 'Show' : 'দেখুন' }}
            </button>
        </form>
    </div>

    {{-- "Fix these before going live" Alert Card --}}
    @if(!empty($setupAlerts))
        <div class="rounded-xl bg-[#fffbeb] border border-[#f5d87e] p-4 space-y-2.5">
            <div class="flex items-center gap-2 text-xs sm:text-sm font-bold text-[#9a6300]">
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $isEn ? 'Fix these before going live' : 'লাইভ করার আগে এগুলো ঠিক করুন' }} ({{ count($setupAlerts) }})</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @foreach($setupAlerts as $alert)
                    <a
                        href="{{ $alert['url'] }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-[#eed079] hover:border-[#c98b00] text-xs font-semibold text-[#7a4f00] transition-colors"
                    >
                        <span>{{ $isEn ? $alert['label_en'] : $alert['label_bn'] }}</span>
                        <span>→</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ORDER STATUS (6 pastel cards matching reference screenshot) --}}
    <section class="space-y-2.5" wire:loading.class="opacity-65">
        <h2 class="text-[11px] font-bold uppercase tracking-wider text-[#777777]">
            {{ $isEn ? 'Order Status' : 'অর্ডার স্ট্যাটাস' }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">
            {{-- Total Orders --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'all']) }}" class="rounded-xl border border-violet-200 bg-gradient-to-br from-[#f6f2ff] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-violet-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'Total orders' : 'মোট অর্ডার' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['total_orders'] }}</div>
                <div class="text-[11px] text-[#555] mt-1.5">• {{ \App\Support\DemoCatalog::formatBdt($metrics['total_order_value']) }} ({{ $isEn ? 'excl. cancelled' : 'বাতিল বাদে' }})</div>
            </a>

            {{-- Delivered --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'delivered']) }}" class="rounded-xl border border-emerald-200 bg-gradient-to-br from-[#ecfdf5] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'Delivered' : 'ডেলিভারড' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['delivered_count'] }}</div>
                <div class="text-[11px] text-emerald-700 font-medium mt-1.5">• {{ \App\Support\DemoCatalog::formatBdt($metrics['delivered_value']) }} {{ $isEn ? 'collected' : 'আদায়' }}</div>
            </a>

            {{-- With Courier --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'with_courier']) }}" class="rounded-xl border border-blue-200 bg-gradient-to-br from-[#eff6ff] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-blue-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'With courier' : 'কুরিয়ারে' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['courier_count'] }}</div>
                <div class="text-[11px] text-blue-700 font-medium mt-1.5">• COD due {{ \App\Support\DemoCatalog::formatBdt($metrics['cod_due_courier']) }}</div>
            </a>

            {{-- To confirm --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'pending']) }}" class="rounded-xl border border-amber-200 bg-gradient-to-br from-[#fffbeb] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-amber-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="phone-call" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'To confirm' : 'কনফার্ম বাকি' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['to_confirm_count'] }}</div>
                <div class="text-[11px] text-amber-700 font-medium mt-1.5">• {{ $isEn ? 'Confirmed/packing' : 'কনফার্মড/প্যাকিং' }} {{ $metrics['confirmed_packing_count'] }}</div>
            </a>

            {{-- Cancelled --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'cancelled']) }}" class="rounded-xl border border-rose-200 bg-gradient-to-br from-[#fff1f2] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-rose-500 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'Cancelled' : 'বাতিল' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['cancelled_count'] }}</div>
                <div class="text-[11px] text-rose-700 font-medium mt-1.5">• {{ \App\Support\DemoCatalog::formatBdt($metrics['cancelled_value']) }}</div>
            </a>

            {{-- Returned --}}
            <a href="{{ route('admin.orders.index', ['tab' => 'returned']) }}" class="rounded-xl border border-orange-200 bg-gradient-to-br from-[#fff7ed] to-white p-4 flex flex-col justify-between hover:shadow-sm transition-shadow">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-[#F58232] text-white flex items-center justify-center shrink-0">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </span>
                    <span class="text-xs font-semibold text-[#202820]">{{ $isEn ? 'Returned' : 'রিটার্নড' }}</span>
                </div>
                <div class="text-2xl font-bold text-[#202820] mt-3">{{ $metrics['returned_count'] }}</div>
                <div class="text-[11px] text-orange-700 font-medium mt-1.5">• {{ \App\Support\DemoCatalog::formatBdt($metrics['returned_value']) }}</div>
            </a>
        </div>
    </section>

    {{-- PERFORMANCE (3 ring gauges + 3-stat mini card matching reference screenshot) --}}
    <section class="space-y-2.5">
        <h2 class="text-[11px] font-bold uppercase tracking-wider text-[#777777]">
            {{ $isEn ? 'Performance' : 'পারফরম্যান্স' }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            @foreach([
                [
                    'label' => $isEn ? 'Delivery success' : 'ডেলিভারি সাকসেস',
                    'sub' => $isEn ? 'Delivered ÷ (delivered + returned)' : 'ডেলিভারড ÷ (ডেলিভারড + রিটার্ন)',
                    'pct' => $metrics['delivery_success_rate'],
                    'color' => '#16a34a',
                ],
                [
                    'label' => $isEn ? 'Return rate' : 'রিটার্ন রেট',
                    'sub' => $isEn ? 'Returned by courier' : 'কুরিয়ার থেকে রিটার্ন',
                    'pct' => $metrics['return_rate'],
                    'color' => '#F58232',
                ],
                [
                    'label' => $isEn ? 'Cancel rate' : 'বাতিলের হার',
                    'sub' => $isEn ? 'Of all orders' : 'মোট অর্ডারের',
                    'pct' => $metrics['cancel_rate'],
                    'color' => '#e11d48',
                ],
            ] as $ring)
                @php
                    $val = $ring['pct'] === null ? 0 : max(0, min(100, (int) $ring['pct']));
                    $offset = $circumference - ($val / 100) * $circumference;
                @endphp
                <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-4">
                    <div class="relative w-14 h-14 shrink-0">
                        <svg viewBox="0 0 48 48" class="w-14 h-14 -rotate-90">
                            <circle cx="24" cy="24" r="20" fill="none" stroke="#eef1ee" stroke-width="5" />
                            <circle
                                cx="24" cy="24" r="20"
                                fill="none"
                                stroke="{{ $ring['color'] }}"
                                stroke-width="5"
                                stroke-linecap="round"
                                stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($offset, 2, '.', '') }}"
                            />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-xs font-bold text-[#202820]">
                            {{ $ring['pct'] === null ? '—' : $ring['pct'].'%' }}
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-[#202820]">{{ $ring['label'] }}</div>
                        <div class="text-[11px] text-[#777777] mt-0.5">{{ $ring['sub'] }}</div>
                    </div>
                </div>
            @endforeach

            {{-- 3-stat mini card --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 grid grid-cols-3 divide-x divide-gray-100 text-center items-center">
                <div class="px-1">
                    <div class="text-xl font-bold text-[#202820]">{{ $metrics['incomplete_orders'] }}</div>
                    <div class="text-[11px] text-[#777777] leading-tight mt-0.5">{{ $isEn ? 'Incomplete orders' : 'অসম্পূর্ণ অর্ডার' }}</div>
                </div>
                <div class="px-1">
                    <div class="text-xl font-bold text-[#202820]">{{ $metrics['payments_to_verify'] }}</div>
                    <div class="text-[11px] text-[#777777] leading-tight mt-0.5">{{ $isEn ? 'Payments to verify' : 'পেমেন্ট যাচাই' }}</div>
                </div>
                <div class="px-1">
                    <div class="text-xl font-bold text-[#202820]">{{ $metrics['reviews_pending'] }}</div>
                    <div class="text-[11px] text-[#777777] leading-tight mt-0.5">{{ $isEn ? 'Reviews pending' : 'পেন্ডিং রিভিউ' }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ACCOUNTS & COURIER (2-column split matching reference screenshot) --}}
    <section class="space-y-2.5">
        <h2 class="text-[11px] font-bold uppercase tracking-wider text-[#777777]">
            {{ $isEn ? 'Accounts & Courier' : 'অ্যাকাউন্টস ও কুরিয়ার' }}
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            {{-- Accounts Summary --}}
            <div class="lg:col-span-7 bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2 font-bold text-sm text-[#202820]">
                        <i data-lucide="wallet" class="w-4 h-4 text-[#164B35]"></i>
                        <span>{{ $isEn ? 'Accounts' : 'অ্যাকাউন্টস' }}</span>
                    </div>
                    <span class="text-xs text-[#777777]">{{ $isEn ? 'Orders in the selected period' : 'নির্বাচিত সময়ের অর্ডার' }}</span>
                </div>

                <div class="divide-y divide-gray-100 text-sm">
                    <div class="px-5 py-3 flex items-center justify-between">
                        <span class="text-[#202820]">{{ $isEn ? 'Order value (excl. cancelled/returned)' : 'অর্ডার মূল্য (বাতিল/রিটার্ন বাদে)' }}</span>
                        <span class="font-bold text-[#202820]">{{ \App\Support\DemoCatalog::formatBdt($metrics['total_order_value']) }}</span>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between bg-emerald-50/40">
                        <span class="text-emerald-700 font-medium">{{ $isEn ? 'Collected on delivered orders' : 'ডেলিভারড অর্ডারে আদায়' }}</span>
                        <span class="font-bold text-emerald-700">{{ \App\Support\DemoCatalog::formatBdt($metrics['delivered_value']) }}</span>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between">
                        <span class="text-[#777777]">— {{ $isEn ? 'of which products' : 'যার মধ্যে পণ্য মূল্য' }}</span>
                        <span class="font-semibold text-[#202820]">{{ \App\Support\DemoCatalog::formatBdt($metrics['delivered_products_value']) }}</span>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between">
                        <span class="text-[#777777]">— {{ $isEn ? 'of which delivery' : 'যার মধ্যে ডেলিভারি চার্জ' }}</span>
                        <span class="font-semibold text-[#202820]">{{ \App\Support\DemoCatalog::formatBdt($metrics['delivered_delivery_value']) }}</span>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between">
                        <span class="text-blue-700 font-medium">{{ $isEn ? 'COD due (with courier)' : 'কুরিয়ারে বকেয়া (COD Due)' }}</span>
                        <span class="font-bold text-blue-700">{{ \App\Support\DemoCatalog::formatBdt($metrics['cod_due_courier']) }}</span>
                    </div>
                </div>
            </div>

            {{-- Courier Auto-Check --}}
            <div class="lg:col-span-5 bg-white rounded-xl border border-gray-200 p-5 flex flex-col">
                <div class="flex items-center gap-2 font-bold text-sm text-[#202820]">
                    <i data-lucide="truck" class="w-4 h-4 text-[#164B35]"></i>
                    <span>{{ $isEn ? 'Courier auto-check' : 'কুরিয়ার অটো-চেক' }}</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-center text-center py-6 space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="truck" class="w-6 h-6"></i>
                    </div>
                    @if($courierConfigured)
                        <p class="text-sm font-semibold text-emerald-700">{{ $isEn ? 'Courier API connected & ready.' : 'কুরিয়ার API সংযুক্ত এবং প্রস্তুত।' }}</p>
                    @else
                        <p class="text-xs sm:text-sm text-[#777777] max-w-xs">
                            {{ $isEn ? 'With Steadfast API keys, parcel booking and delivery checks run automatically.' : 'Steadfast API কী যুক্ত করলে পার্সেল বুকিং ও ডেলিভারি স্ট্যাটাস স্বয়ংক্রিয়ভাবে আপডেট হবে।' }}
                        </p>
                        <a href="{{ route('admin.couriers.index') }}" class="inline-flex items-center gap-1.5 h-8.5 px-4 rounded-full bg-[#164B35] hover:bg-[#103A2A] text-white text-xs font-semibold transition-colors">
                            {{ $isEn ? 'Configure Courier' : 'কুরিয়ার সেটআপ করুন' }} →
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ANALYTICS: Daily Chart, Best-Selling Products & Area Breakdown --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-1">
        {{-- Daily Order Chart --}}
        <div class="lg:col-span-7 bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-[#202820]">{{ $isEn ? 'Daily Order Chart' : 'দৈনিক অর্ডার চার্ট' }}</h3>
                <span class="text-xs text-[#777777]">{{ $daily->count() }} {{ $isEn ? 'active days' : 'দিন' }}</span>
            </div>

            @if($daily->isEmpty())
                <div class="py-12 text-center text-sm text-[#777777]">{{ $isEn ? 'No orders found in this date range.' : 'নির্বাচিত সময়ে কোনো অর্ডার নেই।' }}</div>
            @else
                <div class="h-44 flex items-end gap-2 sm:gap-3 pt-4">
                    @foreach($daily as $point)
                        @php $heightPct = max(12, (int) round(($point['count'] / $maxDailyCount) * 100)); @endphp
                        <div class="flex-1 flex flex-col items-center gap-1.5 min-w-0 group" title="{{ $point['label'] }}: {{ $point['count'] }} orders ({{ \App\Support\DemoCatalog::formatBdt($point['value']) }})">
                            <span class="text-[10px] font-bold text-[#164B35]">{{ $point['count'] }}</span>
                            <div class="w-full max-w-[36px] rounded-t-lg bg-[#164B35] group-hover:bg-[#F58232] transition-colors" style="height: {{ $heightPct }}%;"></div>
                            <span class="text-[10px] text-[#777777] truncate w-full text-center">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Area-wise Order Analytics --}}
        <div class="lg:col-span-5 bg-white rounded-xl border border-gray-200 p-5 space-y-5">
            <div>
                <h3 class="text-sm font-bold text-[#202820] mb-3">{{ $isEn ? 'Area-wise Sales' : 'এলাকাভিত্তিক বিক্রি' }}</h3>
                @php
                    $totalAreaCount = max(1, collect($areaBreakdown)->sum('count'));
                @endphp
                @if(collect($areaBreakdown)->sum('count') === 0)
                    <p class="text-xs text-[#777777] py-3">{{ $isEn ? 'No orders in this date range.' : 'নির্বাচিত সময়ে কোনো অর্ডার নেই।' }}</p>
                @else
                    <div class="space-y-3">
                        @foreach([
                            ['key' => 'inside_dhaka', 'label' => $isEn ? 'Inside Dhaka' : 'ঢাকার ভেতরে', 'color' => 'bg-[#164B35]'],
                            ['key' => 'around_dhaka', 'label' => $isEn ? 'Around Dhaka' : 'ঢাকার আশেপাশে', 'color' => 'bg-blue-500'],
                            ['key' => 'outside_dhaka', 'label' => $isEn ? 'Outside Dhaka' : 'ঢাকার বাইরে', 'color' => 'bg-[#F58232]'],
                        ] as $area)
                            @php
                                $cnt = $areaBreakdown[$area['key']]['count'] ?? 0;
                                $val = $areaBreakdown[$area['key']]['value'] ?? 0;
                                $pct = (int) round(($cnt / $totalAreaCount) * 100);
                            @endphp
                            <div class="space-y-1">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span>{{ $area['label'] }}</span>
                                    <span class="text-[#777777]">{{ $cnt }} · {{ \App\Support\DemoCatalog::formatBdt($val) }} ({{ $pct }}%)</span>
                                </div>
                                <div class="h-2 rounded-full bg-[#F7F8F6] overflow-hidden">
                                    <div class="h-full rounded-full {{ $area['color'] }}" style="width: {{ $pct }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-bold text-[#202820] mb-3">{{ $isEn ? 'Order Sources' : 'অর্ডারের উৎস' }}</h3>
                @if(empty($sourceBreakdown))
                    <p class="text-xs text-[#777777]">{{ $isEn ? 'No order source data in this period.' : 'কোনো তথ্য পাওয়া যায়নি।' }}</p>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach($sourceBreakdown as $src)
                            <div class="px-3 py-2 rounded-xl bg-[#F7F8F6] border border-gray-200 text-xs">
                                <div class="font-bold text-[#202820]">{{ $src['label'] }}</div>
                                <div class="text-[#777777]">{{ $src['count'] }} {{ $isEn ? 'orders' : 'টি' }} · {{ \App\Support\DemoCatalog::formatBdt($src['value']) }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Best-selling Products --}}
        <div class="lg:col-span-12 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#202820]">{{ $isEn ? 'Best-selling Products' : 'সর্বাধিক বিক্রিত পণ্য' }}</h3>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#164B35] hover:text-[#F58232]">{{ $isEn ? 'View catalog' : 'সব পণ্য দেখুন' }} →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F7F8F6] text-[#777777] text-[11px] uppercase">
                        <tr>
                            <th class="px-5 py-2.5 font-semibold">{{ $isEn ? 'Product' : 'পণ্য' }}</th>
                            <th class="px-5 py-2.5 font-semibold">{{ $isEn ? 'Price' : 'মূল্য' }}</th>
                            <th class="px-5 py-2.5 font-semibold">{{ $isEn ? 'Sold' : 'বিক্রি' }}</th>
                            <th class="px-5 py-2.5 font-semibold">{{ $isEn ? 'Stock' : 'স্টক' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topProducts as $prod)
                            <tr>
                                <td class="px-5 py-3 flex items-center gap-3">
                                    <img src="{{ asset($prod->primary_image) }}" alt="" class="w-9 h-9 rounded-lg object-cover bg-[#F7F8F6] shrink-0">
                                    <span class="font-semibold text-[#202820]">{{ $isEn ? $prod->name_en : $prod->name_bn }}</span>
                                </td>
                                <td class="px-5 py-3 font-semibold text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($prod->price) }}</td>
                                <td class="px-5 py-3">{{ number_format((int) $prod->sold_count) }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $prod->stock_quantity > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $prod->stock_quantity > 0 ? $prod->stock_quantity : ($isEn ? 'Out' : 'শেষ') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-[#777777]">{{ $isEn ? 'No products seeded yet.' : 'কোনো পণ্য নেই।' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
