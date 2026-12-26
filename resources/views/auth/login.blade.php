@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'Login — Dream Bazar' : 'লগইন — ড্রিম বাজার')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16" x-data="{ submitted: false, phone: '', password: '' }">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-1.5">
                <div class="w-12 h-12 rounded-2xl bg-[#164B35] text-white flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="user" class="w-6 h-6"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#202820]">{{ $isEn ? 'Welcome Back' : 'স্বাগতম! লগইন করুন' }}</h1>
                <p class="text-sm text-[#777777]">{{ $isEn ? 'Sign in to view your orders and saved items.' : 'আপনার অর্ডার ও উইশলিস্ট দেখতে লগইন করুন।' }}</p>
            </div>

            <div x-show="submitted" x-cloak class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm">
                {{ $isEn ? 'Demo preview: Customer authentication backend will be enabled in Phase 02.' : 'ডেমো প্রিভিউ: পূর্ণাঙ্গ লগইন ব্যাকএন্ড ফেজ ০২-এ যুক্ত করা হবে।' }}
            </div>

            <form @submit.prevent="submitted = true" class="space-y-4">
                <div>
                    <label for="login-phone" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Mobile Number or Email' : 'মোবাইল নম্বর বা ইমেইল' }}</label>
                    <input id="login-phone" type="text" x-model="phone" required placeholder="017XXXXXXXX / email@example.com" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="login-password" class="block text-xs font-bold text-[#202820]">{{ $isEn ? 'Password' : 'পাসওয়ার্ড' }}</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#F58232] hover:underline">{{ $isEn ? 'Forgot password?' : 'পাসওয়ার্ড ভুলে গেছেন?' }}</a>
                    </div>
                    <input id="login-password" type="password" x-model="password" required placeholder="••••••••" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white font-bold text-sm transition-colors cursor-pointer">
                    {{ $isEn ? 'Sign In' : 'লগইন করুন' }}
                </button>
            </form>

            <div class="text-center text-sm text-[#777777] pt-2 border-t border-gray-100">
                {{ $isEn ? "Don't have an account?" : 'অ্যাকাউন্ট নেই?' }}
                <a href="{{ route('register') }}" class="font-bold text-[#164B35] hover:text-[#F58232] ml-1">{{ $isEn ? 'Create Account' : 'রেজিস্ট্রেশন করুন' }}</a>
            </div>
        </div>
    </div>
@endsection
