@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'My Wishlist — Dream Bazar' : 'উইশলিস্ট — ড্রিম বাজার')

@section('content')
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#202820]">{{ $isEn ? 'My Wishlist' : 'আমার পছন্দের তালিকা (উইশলিস্ট)' }}</h1>
            <p class="text-sm text-[#777777] mt-1">{{ $products->count() }} {{ $isEn ? 'saved items' : 'টি পণ্য সংরক্ষিত আছে' }}</p>
        </div>

        @if($products->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 bg-[#F7F8F6] py-16 px-6 text-center">
                <div class="w-14 h-14 rounded-full bg-white border border-gray-200 flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i data-lucide="heart" class="w-6 h-6"></i>
                </div>
                <h2 class="text-base font-bold text-[#202820]">{{ $isEn ? 'Your wishlist is empty' : 'আপনার উইশলিস্টে কোনো পণ্য নেই' }}</h2>
                <p class="text-sm text-[#777777] mt-1">{{ $isEn ? 'Tap the heart icon on any product to save it for later.' : 'পছন্দের যেকোনো পণ্যের হার্ট আইকনে ক্লিক করে এখানে সংরক্ষণ করুন।' }}</p>
                <a href="{{ route('products.index') }}" class="mt-4 h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-semibold inline-flex items-center">
                    {{ $isEn ? 'Explore Products' : 'পণ্য দেখুন' }}
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
