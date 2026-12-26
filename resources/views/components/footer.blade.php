@php
    $isEn = app()->getLocale() === 'en';
    $brand = \App\Services\StoreSettingsService::brand();
@endphp
<footer class="bg-[#103A2A] text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
            {{-- Brand Info --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center">
                        <svg viewBox="0 0 32 32" class="w-6 h-6 text-white" fill="none" aria-hidden="true">
                            <path d="M6 12.5C6 11.67 6.67 11 7.5 11H24.5C25.33 11 26 11.67 26 12.5L24.4 25C24.28 26.14 23.32 27 22.17 27H9.83C8.68 27 7.72 26.14 7.6 25L6 12.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M11 11V9C11 6.24 13.24 4 16 4C18.76 4 21 6.24 21 9V11" stroke="#F58232" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="16" cy="19" r="2.2" fill="#F58232"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Dream <span class="text-[#F58232]">Bazar</span></span>
                </a>
                <p class="text-sm text-white/75 leading-relaxed">
                    {{ $isEn ? $brand['description_en'] : $brand['description_bn'] }}
                </p>
                <div class="flex items-center gap-2.5 pt-1">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-[#F58232] flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.6v3h2.7v8h3.2z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-[#F58232] flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-[#F58232] flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.76-1.77C18.28 5 12 5 12 5s-6.28 0-7.84.43A2.5 2.5 0 0 0 2.4 7.2C2 8.77 2 12 2 12s0 3.23.4 4.8a2.5 2.5 0 0 0 1.76 1.77C5.72 19 12 19 12 19s6.28 0 7.84-.43a2.5 2.5 0 0 0 1.76-1.77C22 15.23 22 12 22 12s0-3.23-.4-4.8zM10 15V9l5.2 3L10 15z"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $brand['whatsapp'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-[#25D366] flex items-center justify-center transition-colors">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            {{-- Customer Service --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    {{ $isEn ? 'Customer Service' : 'গ্রাহক সেবা' }}
                </h3>
                <ul class="space-y-2.5 text-sm text-white/75">
                    <li><a href="{{ route('orders.track') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Track Your Order' : 'অর্ডার ট্র্যাক করুন' }}</a></li>
                    <li><a href="{{ route('orders.index') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'My Orders' : 'আমার অর্ডারসমূহ' }}</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'My Wishlist' : 'উইশলিস্ট' }}</a></li>
                    <li><a href="{{ route('pages.delivery') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Delivery Information' : 'ডেলিভারি তথ্য' }}</a></li>
                    <li><a href="{{ route('pages.contact') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Contact Us' : 'যোগাযোগ করুন' }}</a></li>
                </ul>
            </div>

            {{-- Company & Policies --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    {{ $isEn ? 'Policies & Info' : 'নীতিমালা ও তথ্য' }}
                </h3>
                <ul class="space-y-2.5 text-sm text-white/75">
                    <li><a href="{{ route('pages.about') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'About Us' : 'আমাদের সম্পর্কে' }}</a></li>
                    <li><a href="{{ route('pages.return') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Return Policy' : 'রিটার্ন পলিসি' }}</a></li>
                    <li><a href="{{ route('pages.privacy') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Privacy Policy' : 'প্রাইভেসি পলিসি' }}</a></li>
                    <li><a href="{{ route('pages.terms') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'Terms & Conditions' : 'শর্তাবলী' }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-[#F58232] transition-colors">{{ $isEn ? 'All Products' : 'সকল পণ্য' }}</a></li>
                </ul>
            </div>

            {{-- Contact Details --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    {{ $isEn ? 'Contact Us' : 'যোগাযোগ' }}
                </h3>
                <ul class="space-y-3 text-sm text-white/80">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#F58232] shrink-0 mt-0.5"></i>
                        <span>{{ $isEn ? $brand['address_en'] : $brand['address_bn'] }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="phone-call" class="w-4 h-4 text-[#F58232] shrink-0"></i>
                        <a href="tel:{{ $brand['phone_tel'] }}" class="hover:text-[#F58232] transition-colors font-semibold">{{ $brand['phone'] }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="message-circle" class="w-4 h-4 text-[#25D366] shrink-0"></i>
                        <a href="https://wa.me/{{ $brand['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#25D366] transition-colors">
                            {{ $isEn ? 'WhatsApp Support' : 'হোয়াটসঅ্যাপ সাপোর্ট' }}
                        </a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-[#F58232] shrink-0"></i>
                        <a href="mailto:{{ $brand['email'] }}" class="hover:text-[#F58232] transition-colors">{{ $brand['email'] }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="clock" class="w-4 h-4 text-[#F58232] shrink-0"></i>
                        <span>{{ $isEn ? $brand['hours_en'] : $brand['hours_bn'] }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10 bg-[#0b2a1e]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/65">
            <p>{{ !empty($brand['copyright']) ? $brand['copyright'] : '© '.date('Y').' '.$brand['name'].' ('.($isEn ? 'All rights reserved' : 'সর্বস্বত্ব সংরক্ষিত').')' }}</p>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-white/10 text-white/85 font-medium">{{ $isEn ? 'Cash on Delivery' : 'ক্যাশ অন ডেলিভারি' }}</span>
                <span class="px-2 py-0.5 rounded bg-white/10 text-white/85 font-medium">{{ $isEn ? '64 Districts' : '৬৪ জেলায় ডেলিভারি' }}</span>
            </div>
        </div>
    </div>
</footer>
