@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
    $brand = config('dreambazar.brand');
    $title = $isEn ? $page['title_en'] : $page['title_bn'];
@endphp

@section('title', $title.' — Dream Bazar')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-10 space-y-6">
            <div>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#164B35] hover:text-[#F58232]">← {{ $isEn ? 'Back to Home' : 'হোমে ফিরে যান' }}</a>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#202820] mt-2">{{ $title }}</h1>
            </div>

            <p class="text-[15px] text-[#202820]/85 leading-relaxed">
                {{ $isEn ? $page['body_en'] : $page['body_bn'] }}
            </p>

            @if($pageKey === 'delivery-info')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    @foreach($zones as $zone)
                        <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200">
                            <div class="text-sm font-bold text-[#202820]">{{ $isEn ? $zone['label_en'] : $zone['label_bn'] }}</div>
                            <div class="text-2xl font-bold text-[#164B35] mt-1">{{ \App\Support\DemoCatalog::formatBdt($zone['charge']) }}</div>
                            <div class="text-xs text-[#777777] mt-1">{{ $isEn ? $zone['eta_en'] : $zone['eta_bn'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($pageKey === 'contact')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-sm">
                    <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 space-y-1.5">
                        <div class="font-bold text-[#164B35]">{{ $isEn ? 'Hotline & WhatsApp' : 'হটলাইন ও হোয়াটসঅ্যাপ' }}</div>
                        <div>{{ $brand['phone'] }}</div>
                        <a href="https://wa.me/{{ $brand['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="text-[#25D366] font-semibold hover:underline">
                            {{ $isEn ? 'Chat on WhatsApp' : 'হোয়াটসঅ্যাপে চ্যাট করুন' }} →
                        </a>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 space-y-1.5">
                        <div class="font-bold text-[#164B35]">{{ $isEn ? 'Address & Hours' : 'ঠিকানা ও সময়' }}</div>
                        <div>{{ $isEn ? $brand['address_en'] : $brand['address_bn'] }}</div>
                        <div class="text-xs text-[#777777]">{{ $isEn ? $brand['hours_en'] : $brand['hours_bn'] }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
