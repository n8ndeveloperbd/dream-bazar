@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'Forgot Password — Dream Bazar' : 'পাসওয়ার্ড রিসেট — ড্রিম বাজার')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16" x-data="{ sent: false }">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-1.5">
                <div class="w-12 h-12 rounded-2xl bg-[#F58232]/15 text-[#F58232] flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="key-round" class="w-6 h-6"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#202820]">{{ $isEn ? 'Reset Password' : 'পাসওয়ার্ড পুনরুদ্ধার করুন' }}</h1>
                <p class="text-sm text-[#777777]">{{ $isEn ? 'Enter your mobile number or email to receive a reset link.' : 'পাসওয়ার্ড রিসেট করতে আপনার মোবাইল নম্বর বা ইমেইল দিন।' }}</p>
            </div>

            <div x-show="sent" x-cloak class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm">
                {{ $isEn ? 'Demo preview: Reset instructions would be sent when authentication backend is enabled in Phase 02.' : 'ডেমো প্রিভিউ: ফেজ ০২-এ ব্যাকএন্ড যুক্ত হলে রিসেট লিংক বা OTP পাঠানো হবে।' }}
            </div>

            <form @submit.prevent="sent = true" class="space-y-4">
                <div>
                    <label for="fp-input" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Mobile Number or Email' : 'মোবাইল নম্বর বা ইমেইল' }}</label>
                    <input id="fp-input" type="text" required placeholder="017XXXXXXXX / email@example.com" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white font-bold text-sm transition-colors cursor-pointer">
                    {{ $isEn ? 'Send Reset Request' : 'রিসেট রিকোয়েস্ট পাঠান' }}
                </button>
            </form>

            <div class="text-center text-sm pt-2 border-t border-gray-100">
                <a href="{{ route('login') }}" class="font-semibold text-[#164B35] hover:text-[#F58232]">← {{ $isEn ? 'Back to Login' : 'লগইনে ফিরে যান' }}</a>
            </div>
        </div>
    </div>
@endsection
