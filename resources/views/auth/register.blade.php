@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'Register — Dream Bazar' : 'রেজিস্ট্রেশন — ড্রিম বাজার')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16" x-data="{ submitted: false }">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-1.5">
                <div class="w-12 h-12 rounded-2xl bg-[#164B35] text-white flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="user-plus" class="w-6 h-6"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#202820]">{{ $isEn ? 'Create Your Account' : 'নতুন অ্যাকাউন্ট তৈরি করুন' }}</h1>
                <p class="text-sm text-[#777777]">{{ $isEn ? 'Faster checkout, order tracking, and exclusive deals.' : 'দ্রুত অর্ডার, ট্র্যাকিং এবং বিশেষ অফার উপভোগ করুন।' }}</p>
            </div>

            <div x-show="submitted" x-cloak class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm">
                {{ $isEn ? 'Demo preview: Account registration backend will be connected in Phase 02.' : 'ডেমো প্রিভিউ: রেজিস্ট্রেশন ব্যাকএন্ড ফেজ ০২-এ যুক্ত করা হবে।' }}
            </div>

            <form @submit.prevent="submitted = true" class="space-y-4">
                <div>
                    <label for="reg-name" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Full Name' : 'আপনার সম্পূর্ণ নাম' }}</label>
                    <input id="reg-name" type="text" required placeholder="{{ $isEn ? 'e.g. Tanvir Ahmed' : 'যেমন: তানভীর আহমেদ' }}" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>
                <div>
                    <label for="reg-phone" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Mobile Number' : 'মোবাইল নম্বর' }}</label>
                    <input id="reg-phone" type="tel" required placeholder="017XXXXXXXX" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>
                <div>
                    <label for="reg-email" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Email (Optional)' : 'ইমেইল (ঐচ্ছিক)' }}</label>
                    <input id="reg-email" type="email" placeholder="name@example.com" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>
                <div>
                    <label for="reg-pass" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Password' : 'পাসওয়ার্ড' }}</label>
                    <input id="reg-pass" type="password" required minlength="6" placeholder="••••••••" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white font-bold text-sm transition-colors cursor-pointer">
                    {{ $isEn ? 'Create Account' : 'অ্যাকাউন্ট খুলুন' }}
                </button>
            </form>

            <div class="text-center text-sm text-[#777777] pt-2 border-t border-gray-100">
                {{ $isEn ? 'Already have an account?' : 'আগে থেকেই অ্যাকাউন্ট আছে?' }}
                <a href="{{ route('login') }}" class="font-bold text-[#164B35] hover:text-[#F58232] ml-1">{{ $isEn ? 'Sign In' : 'লগইন করুন' }}</a>
            </div>
        </div>
    </div>
@endsection
