@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'My Orders — Dream Bazar' : 'আমার অর্ডারসমূহ — ড্রিম বাজার')

@section('content')
    <div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#202820]">{{ $isEn ? 'My Orders' : 'আমার অর্ডারসমূহ' }}</h1>
                <p class="text-xs sm:text-sm text-[#777777] mt-1">{{ $isEn ? 'Recent orders saved in this browser session and sample demo orders.' : 'এই সেশনে আপনার করা অর্ডার এবং নমুনা ডেমো অর্ডারের তালিকা।' }}</p>
            </div>
            <a href="{{ route('orders.track') }}" class="h-10 px-4 rounded-xl bg-[#164B35] text-white text-sm font-semibold inline-flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
                <span>{{ $isEn ? 'Track Order' : 'অর্ডার ট্র্যাক' }}</span>
            </a>
        </div>

        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-[#164B35] text-base">{{ $order['order_id'] }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F7F8F6] border border-gray-200 text-xs font-bold uppercase text-[#202820]">
                                {{ str_replace('_', ' ', $order['status']) }}
                            </span>
                        </div>
                        <div class="text-sm font-medium text-[#202820]">
                            {{ collect($order['items'])->pluck('name_bn')->implode(', ') }}
                        </div>
                        <div class="text-xs text-[#777777]">{{ $order['created_at'] }} · {{ $order['address'] }}</div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                        <div class="text-right">
                            <div class="text-[11px] text-[#777777]">{{ $isEn ? 'Total (COD)' : 'সর্বমোট' }}</div>
                            <div class="text-lg font-bold text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($order['total']) }}</div>
                        </div>
                        <a
                            href="{{ route('orders.track', ['order_id' => $order['order_id'], 'phone' => $order['phone']]) }}"
                            class="h-9 px-4 rounded-lg border border-[#164B35]/30 text-[#164B35] hover:bg-[#164B35] hover:text-white text-xs font-bold inline-flex items-center transition-colors"
                        >
                            {{ $isEn ? 'Track' : 'ট্র্যাক' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
