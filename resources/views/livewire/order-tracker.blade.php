@php $isEn = app()->getLocale() === 'en'; @endphp

<div class="max-w-4xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="text-center max-w-xl mx-auto mb-8">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#164B35]/10 text-[#164B35] text-xs font-bold mb-2">
            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
            <span>{{ $isEn ? 'LIVE DEMO TRACKING' : 'অর্ডার স্ট্যাটাস ট্র্যাকার' }}</span>
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#202820]">{{ $isEn ? 'Track Your Order' : 'আপনার অর্ডার ট্র্যাক করুন' }}</h1>
        <p class="text-sm text-[#777777] mt-1.5">
            {{ $isEn ? 'Enter your Order ID and mobile number to see live delivery progress.' : 'আপনার অর্ডার আইডি ও মোবাইল নম্বর দিয়ে ডেলিভারির সর্বশেষ অবস্থা জানুন।' }}
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-7">
        <form wire:submit="track" class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 items-end">
            <div class="sm:col-span-5">
                <label for="track-order-id" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Order ID' : 'অর্ডার আইডি' }}</label>
                <input id="track-order-id" type="text" wire:model="orderId" placeholder="e.g. DB-10482" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]">
                @error('orderId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-4">
                <label for="track-phone" class="block text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Phone Number' : 'মোবাইল নম্বর' }}</label>
                <input id="track-phone" type="tel" wire:model="phone" placeholder="01711223344" class="w-full h-11 px-3.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]">
                @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="w-full h-11 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white font-bold text-sm flex items-center justify-center gap-2 transition-colors cursor-pointer">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>{{ $isEn ? 'Track Order' : 'ট্র্যাক করুন' }}</span>
                </button>
            </div>
        </form>

        {{-- Demo Order Quick Buttons --}}
        <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center gap-2 text-xs">
            <span class="text-[#777777] font-semibold">{{ $isEn ? 'Try demo orders:' : 'ডেমো অর্ডার দিয়ে দেখুন:' }}</span>
            @foreach($demoOrders as $demo)
                <button
                    type="button"
                    wire:click="fillDemo('{{ $demo['order_id'] }}', '{{ $demo['phone'] }}')"
                    class="px-2.5 py-1 rounded-lg bg-[#F7F8F6] hover:bg-[#164B35] hover:text-white border border-gray-200 font-semibold transition-colors cursor-pointer"
                >
                    {{ $demo['order_id'] }} ({{ $demo['phone'] }})
                </button>
            @endforeach
        </div>
    </div>

    {{-- Result Display --}}
    @if($searched)
        @if($order)
            <div class="mt-6 bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-7 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-gray-100">
                    <div>
                        <div class="text-xs font-semibold text-[#777777]">{{ $isEn ? 'Order ID' : 'অর্ডার আইডি' }}</div>
                        <div class="text-2xl font-bold text-[#164B35]">{{ $order['order_id'] }}</div>
                        <div class="text-xs text-[#777777] mt-0.5">{{ $order['created_at'] }}</div>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#164B35]/10 text-[#164B35] text-xs font-bold uppercase">
                            {{ str_replace('_', ' ', $order['status']) }}
                        </span>
                        <div class="text-xs text-[#777777] mt-1">{{ $isEn ? 'ETA:' : 'ডেলিভারি:' }} <span class="font-semibold text-[#202820]">{{ $order['eta'] }}</span></div>
                    </div>
                </div>

                {{-- 5-Step Progress Timeline --}}
                <div>
                    <h2 class="text-sm font-bold text-[#202820] mb-5">{{ $isEn ? 'Order Progress' : 'অর্ডারের অগ্রগতি' }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                        @foreach($steps as $i => $step)
                            @php
                                $done = $i <= $statusIndex;
                                $current = $i === $statusIndex;
                            @endphp
                            <div class="flex sm:flex-col items-center sm:text-center gap-3 sm:gap-2">
                                <div class="w-11 h-11 rounded-full flex items-center justify-center border-2 shrink-0 {{ $done ? ($current ? 'bg-[#F58232] border-[#F58232] text-white shadow-md' : 'bg-[#164B35] border-[#164B35] text-white') : 'bg-[#F7F8F6] border-gray-200 text-gray-400' }}">
                                    <i data-lucide="{{ $step['icon'] }}" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <div class="text-xs sm:text-[13px] font-bold {{ $done ? 'text-[#202820]' : 'text-[#777777]' }}">
                                        {{ $isEn ? $step['label_en'] : $step['label_bn'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Order Details Summary --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-gray-100 text-sm">
                    <div class="p-4 rounded-xl bg-[#F7F8F6] space-y-1">
                        <div class="text-xs font-bold text-[#777777] uppercase">{{ $isEn ? 'Delivery Details' : 'ডেলিভারি তথ্য' }}</div>
                        <div class="font-bold text-[#202820]">{{ $order['customer_name'] }}</div>
                        <div class="text-[#777777]">{{ $order['phone'] }}</div>
                        <div class="text-[#202820]/85">{{ $order['address'] }}</div>
                        <div class="text-xs text-[#164B35] font-semibold pt-1">{{ $order['courier'] }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F7F8F6] space-y-2">
                        <div class="text-xs font-bold text-[#777777] uppercase">{{ $isEn ? 'Items' : 'পণ্যসমূহ' }}</div>
                        @foreach($order['items'] as $item)
                            <div class="flex justify-between gap-2 text-xs sm:text-sm">
                                <span>{{ $item['name_bn'] }} × {{ $item['qty'] }}</span>
                                <span class="font-semibold">{{ \App\Support\DemoCatalog::formatBdt($item['price'] * $item['qty']) }}</span>
                            </div>
                        @endforeach
                        <div class="flex justify-between pt-2 border-t border-gray-200 font-bold">
                            <span>{{ $isEn ? 'Total (COD)' : 'সর্বমোট (COD)' }}</span>
                            <span class="text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($order['total']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-6 text-center">
                <h3 class="text-base font-bold text-red-800">{{ $isEn ? 'Order not found' : 'অর্ডারটি খুঁজে পাওয়া যায়নি' }}</h3>
                <p class="text-sm text-red-700 mt-1">{{ $isEn ? 'Please double-check your Order ID and phone number or click one of the demo orders above.' : 'অর্ডার আইডি ও মোবাইল নম্বরটি সঠিকভাবে মিলিয়ে নিন অথবা উপরের ডেমো অর্ডারগুলো ব্যবহার করুন।' }}</p>
            </div>
        @endif
    @endif
</div>
