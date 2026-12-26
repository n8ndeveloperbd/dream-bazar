@php
    $isEn = app()->getLocale() === 'en';
    $announcement = \App\Services\StoreSettingsService::announcement();
    $brand = \App\Services\StoreSettingsService::brand();
@endphp
@if($announcement['visible'])
<div class="bg-[#103A2A] text-white text-xs sm:text-[13px] py-2 px-4">
    <div class="max-w-7xl mx-auto flex items-center justify-center sm:justify-between gap-4">
        <div class="flex items-center gap-2 font-medium tracking-wide">
            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#F58232] shrink-0"></i>
            <span>{{ $isEn ? $announcement['en'] : $announcement['bn'] }}</span>
        </div>
        <div class="hidden sm:flex items-center gap-5 text-white/85">
            <a href="{{ route('orders.track') }}" class="hover:text-[#F58232] transition-colors flex items-center gap-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                <span>{{ $isEn ? 'Track Order' : 'অর্ডার ট্র্যাক' }}</span>
            </a>
            <a href="tel:{{ $brand['phone_tel'] }}" class="hover:text-[#F58232] transition-colors flex items-center gap-1.5">
                <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                <span>{{ $brand['phone'] }}</span>
            </a>
        </div>
    </div>
</div>
@endif
