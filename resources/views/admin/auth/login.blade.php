@php
    $isEn = app()->getLocale() === 'en';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'bn' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isEn ? 'Admin Login — Dream Bazar' : 'অ্যাডমিন লগইন — ড্রিম বাজার' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8F6] text-[#202820] flex flex-col justify-center py-10 px-4">
    <div class="w-full max-w-md mx-auto">
        {{-- Brand Header --}}
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#164B35] flex items-center justify-center shadow-sm">
                    <svg viewBox="0 0 32 32" class="w-6 h-6 text-white" fill="none" aria-hidden="true">
                        <path d="M6 12.5C6 11.67 6.67 11 7.5 11H24.5C25.33 11 26 11.67 26 12.5L24.4 25C24.28 26.14 23.32 27 22.17 27H9.83C8.68 27 7.72 26.14 7.6 25L6 12.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M11 11V9C11 6.24 13.24 4 16 4C18.76 4 21 6.24 21 9V11" stroke="#F58232" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="16" cy="19" r="2.2" fill="#F58232"/>
                    </svg>
                </div>
                <div class="text-left">
                    <div class="text-xl font-bold text-[#164B35] leading-tight">Dream <span class="text-[#F58232]">Bazar</span></div>
                    <div class="text-xs font-semibold text-[#777777]">{{ $isEn ? 'Admin Control Center' : 'অ্যাডমিন কন্ট্রোল প্যানেল' }}</div>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl font-bold text-[#202820]">{{ $isEn ? 'Administrator Sign In' : 'অ্যাডমিনিস্ট্রেটর লগইন' }}</h1>
                    <p class="text-xs text-[#777777] mt-0.5">{{ $isEn ? 'Authorized staff access only' : 'শুধুমাত্র অনুমোদিত স্টাফদের জন্য' }}</p>
                </div>
                <div class="flex items-center rounded-lg border border-gray-200 bg-[#F7F8F6] p-0.5 text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-1 rounded {{ !$isEn ? 'bg-[#164B35] text-white' : 'text-[#202820]' }}">বাংলা</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 rounded {{ $isEn ? 'bg-[#164B35] text-white' : 'text-[#202820]' }}">EN</a>
                </div>
            </div>

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm space-y-1">
                    @foreach($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="admin-email" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Email Address' : 'ইমেইল ঠিকানা' }}</label>
                    <input
                        id="admin-email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@dreambazar.com.bd"
                        class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15"
                    >
                </div>

                <div>
                    <label for="admin-password" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Password' : 'পাসওয়ার্ড' }}</label>
                    <input
                        id="admin-password"
                        name="password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15"
                    >
                </div>

                <label class="flex items-center gap-2 text-xs text-[#777777] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="accent-[#164B35] rounded">
                    <span>{{ $isEn ? 'Keep me signed in' : 'লগইন ধরে রাখুন' }}</span>
                </label>

                <button
                    type="submit"
                    class="w-full h-11 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white font-bold text-sm flex items-center justify-center gap-2 transition-colors cursor-pointer"
                >
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    <span>{{ $isEn ? 'Sign In to Admin' : 'অ্যাডমিন প্যানেলে প্রবেশ করুন' }}</span>
                </button>
            </form>

            @if(app()->environment('local', 'testing'))
                <div class="p-3 rounded-xl bg-[#F7F8F6] border border-gray-200 text-[11px] text-[#777777] space-y-1">
                    <div class="font-bold text-[#202820]">Local Dev Seeded Accounts:</div>
                    <div>Super Admin: <code class="text-[#164B35]">admin@dreambazar.com.bd</code> / <code class="text-[#164B35]">DreamAdmin@2026</code></div>
                    <div>Order Manager: <code class="text-[#164B35]">orders@dreambazar.com.bd</code> / <code class="text-[#164B35]">OrderMgr@2026</code></div>
                </div>
            @endif
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#164B35] hover:text-[#F58232]">
                ← {{ $isEn ? 'Back to Storefront' : 'স্টোরফ্রন্টে ফিরে যান' }}
            </a>
        </div>
    </div>
</body>
</html>
