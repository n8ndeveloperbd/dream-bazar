@php $isEn = app()->getLocale() === 'en'; @endphp

<div>
    @if($open && $product)
        <div
            class="fixed inset-0 z-[65] flex items-end sm:items-center justify-center p-0 sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-label="{{ $isEn ? 'Quick Order' : 'কুইক অর্ডার' }}"
            data-testid="quick-order-modal"
        >
            <div wire:click="close" class="absolute inset-0 bg-black/55 backdrop-blur-[1px]"></div>

            <div class="relative w-full max-w-xl max-h-[92vh] bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl flex flex-col overflow-hidden">
                {{-- Header --}}
                <div class="px-5 py-4 bg-[#164B35] text-white flex items-center justify-between shrink-0">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold">{{ $isEn ? 'Quick Cash on Delivery Order' : 'দ্রুত ক্যাশ অন ডেলিভারি অর্ডার' }}</h2>
                        <p class="text-[11px] text-white/80">{{ $isEn ? 'Complete your order in 30 seconds — pay after receiving.' : 'মাত্র ৩০ সেকেন্ডে অর্ডার করুন — পণ্য হাতে পেয়ে মূল্য দিন।' }}</p>
                    </div>
                    <button type="button" wire:click="close" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center cursor-pointer" aria-label="Close quick order">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="flex-1 overflow-y-auto p-5">
                    @if($confirmedOrder)
                        <div class="text-center py-6 space-y-4">
                            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                                <i data-lucide="check-circle-2" class="w-9 h-9"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-[#164B35]">
                                {{ $isEn ? 'Thank you! Order Received' : 'ধন্যবাদ! আপনার অর্ডার গ্রহণ করা হয়েছে' }}
                            </h3>
                            <p class="text-sm text-[#777777]">
                                {{ $isEn ? 'Demo Order ID:' : 'ডেমো অর্ডার আইডি:' }}
                                <span class="font-bold text-[#202820] bg-[#F7F8F6] px-2.5 py-0.5 rounded border border-gray-200">{{ $confirmedOrder['order_id'] }}</span>
                            </p>

                            <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 text-left text-sm space-y-2">
                                <div class="flex justify-between gap-4"><span class="text-[#777777]">{{ $isEn ? 'Customer:' : 'গ্রাহকের নাম:' }}</span><span class="font-semibold text-right">{{ $confirmedOrder['customer_name'] }}</span></div>
                                <div class="flex justify-between gap-4"><span class="text-[#777777]">{{ $isEn ? 'Phone:' : 'মোবাইল:' }}</span><span class="font-semibold">{{ $confirmedOrder['phone'] }}</span></div>
                                <div class="flex justify-between gap-4"><span class="text-[#777777]">{{ $isEn ? 'Estimated ETA:' : 'আনুমানিক ডেলিভারি:' }}</span><span class="font-semibold">{{ $confirmedOrder['eta'] }}</span></div>
                                <div class="flex justify-between gap-4 pt-2 border-t border-gray-200"><span class="font-bold">{{ $isEn ? 'Payable (COD):' : 'মোট প্রদেয় (COD):' }}</span><span class="font-bold text-lg text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($confirmedOrder['total']) }}</span></div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                                <a
                                    href="{{ route('orders.track', ['order_id' => $confirmedOrder['order_id'], 'phone' => $confirmedOrder['phone']]) }}"
                                    class="flex-1 h-11 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white text-sm font-bold flex items-center justify-center"
                                >
                                    {{ $isEn ? 'Track Order' : 'অর্ডার ট্র্যাক করুন' }}
                                </a>
                                <button
                                    type="button"
                                    wire:click="close"
                                    class="flex-1 h-11 rounded-xl border border-gray-300 bg-white text-sm font-bold cursor-pointer"
                                >
                                    {{ $isEn ? 'Done' : 'বন্ধ করুন' }}
                                </button>
                            </div>
                        </div>
                    @else
                        <form wire:submit="confirmOrder" class="space-y-4">
                            {{-- Selected Product Summary --}}
                            <div class="flex items-center gap-3.5 p-3 rounded-xl bg-[#F7F8F6] border border-gray-200">
                                <img src="{{ asset($product['image']) }}" alt="{{ \App\Support\DemoCatalog::localizedName($product) }}" class="w-16 h-16 rounded-lg object-cover bg-white shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-bold text-[#202820] line-clamp-2 leading-snug">
                                        {{ \App\Support\DemoCatalog::localizedName($product) }}
                                    </div>
                                    <div class="flex items-center justify-between gap-2 mt-1.5">
                                        <span class="text-sm font-bold text-[#164B35]">
                                            {{ \App\Support\DemoCatalog::formatBdt($product['price']) }}
                                        </span>
                                        <div class="inline-flex items-center rounded-lg border border-gray-300 bg-white overflow-hidden">
                                            <button type="button" wire:click="decrement" class="w-7 h-7 flex items-center justify-center hover:bg-gray-100 cursor-pointer" aria-label="Decrease">−</button>
                                            <span class="w-8 text-center text-xs font-bold">{{ $qty }}</span>
                                            <button type="button" wire:click="increment" class="w-7 h-7 flex items-center justify-center hover:bg-gray-100 cursor-pointer" aria-label="Increase">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Customer Form --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="qo-name" class="block text-xs font-bold text-[#202820] mb-1">{{ $isEn ? 'Customer Name *' : 'আপনার নাম *' }}</label>
                                    <input id="qo-name" name="customerName" type="text" wire:model="customerName" placeholder="{{ $isEn ? 'Full Name' : 'সম্পূর্ণ নাম লিখুন' }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                                    @error('customerName') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="qo-phone" class="block text-xs font-bold text-[#202820] mb-1">{{ $isEn ? 'Mobile Number *' : 'মোবাইল নম্বর *' }}</label>
                                    <input id="qo-phone" name="customerPhone" type="tel" wire:model="customerPhone" placeholder="017XXXXXXXX" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15">
                                    @error('customerPhone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="qo-address" class="block text-xs font-bold text-[#202820] mb-1">{{ $isEn ? 'Full Delivery Address *' : 'সম্পূর্ণ ডেলিভারি ঠিকানা *' }}</label>
                                <textarea id="qo-address" name="deliveryAddress" wire:model="deliveryAddress" rows="2" placeholder="{{ $isEn ? 'House, Road, Area, Thana, District' : 'বাসা/হোল্ডিং, রোড, এলাকা, থানা ও জেলা' }}" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35] focus:ring-2 focus:ring-[#164B35]/15"></textarea>
                                @error('deliveryAddress') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Delivery Zone Selector --}}
                            <div>
                                <div class="text-xs font-bold text-[#202820] mb-1.5">{{ $isEn ? 'Select Delivery Zone' : 'ডেলিভারি জোন নির্বাচন করুন' }}</div>
                                <div class="space-y-2">
                                    @foreach($zones as $zone)
                                        <label class="flex items-center justify-between gap-3 p-2.5 rounded-xl border cursor-pointer transition-colors {{ $deliveryZone === $zone['key'] ? 'border-[#164B35] bg-[#164B35]/5' : 'border-gray-200 hover:bg-[#F7F8F6]' }}">
                                            <span class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#202820]">
                                                <input type="radio" wire:model.live="deliveryZone" value="{{ $zone['key'] }}" class="accent-[#164B35]">
                                                <span>{{ $isEn ? $zone['label_en'] : $zone['label_bn'] }}</span>
                                            </span>
                                            <span class="text-xs sm:text-sm font-bold text-[#164B35] shrink-0">{{ \App\Support\DemoCatalog::formatBdt($zone['charge']) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label for="qo-notes" class="block text-xs font-bold text-[#202820] mb-1">{{ $isEn ? 'Additional Notes (Optional)' : 'অতিরিক্ত নোট (ঐচ্ছিক)' }}</label>
                                <input id="qo-notes" type="text" wire:model="notes" placeholder="{{ $isEn ? 'Size, color preference, or delivery time' : 'সাইজ, কালার অথবা ডেলিভারি সময়' }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]">
                            </div>

                            {{-- Coupon Code Input --}}
                            <div class="space-y-1.5">
                                <label for="qo-coupon" class="block text-xs font-bold text-[#202820]">{{ $isEn ? 'Coupon Code (Optional)' : 'কুপন কোড (ঐচ্ছিক)' }}</label>
                                <div class="flex gap-2">
                                    <input id="qo-coupon" type="text" wire:model="couponCode" placeholder="e.g. SAVE10" class="flex-1 h-9 px-3 rounded-xl border border-gray-300 text-xs sm:text-sm uppercase focus:outline-none focus:border-[#164B35]">
                                    <button type="button" wire:click="applyCoupon" class="h-9 px-4 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white text-xs font-bold cursor-pointer">
                                        {{ $isEn ? 'Apply' : 'প্রয়োগ' }}
                                    </button>
                                </div>
                                @if($couponFeedback !== '')
                                    <p class="text-xs font-medium {{ $couponValid ? 'text-emerald-700' : 'text-red-600' }}">{{ $couponFeedback }}</p>
                                @endif
                            </div>

                            {{-- Live Order Total Breakdown --}}
                            <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 space-y-1.5 text-sm">
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Product Subtotal' : 'পণ্যের মূল্য' }} ({{ $qty }}x)</span><span class="font-semibold">{{ \App\Services\PricingService::formatBdt($this->subtotal) }}</span></div>
                                @if($couponDiscount > 0)
                                    <div class="flex justify-between text-emerald-700"><span class="font-medium">{{ $isEn ? 'Coupon Discount' : 'কুপন ছাড়' }}</span><span class="font-bold">-{{ \App\Services\PricingService::formatBdt($couponDiscount) }}</span></div>
                                @endif
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Delivery Charge' : 'ডেলিভারি চার্জ' }}</span><span class="font-semibold">{{ \App\Services\PricingService::formatBdt($this->deliveryCharge) }}</span></div>
                                <div class="flex justify-between pt-2 border-t border-gray-200 text-base font-bold">
                                    <span>{{ $isEn ? 'Order Total' : 'সর্বমোট বিল' }}</span>
                                    <span class="text-[#164B35]" data-testid="qo-total">{{ \App\Services\PricingService::formatBdt($this->grandTotal) }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 text-xs text-[#164B35] bg-emerald-50 border border-emerald-200/80 rounded-xl px-3.5 py-2.5">
                                <i data-lucide="banknote" class="w-4 h-4 shrink-0"></i>
                                <span>{{ $isEn ? 'Payment Method: Cash on Delivery (Pay when your parcel arrives).' : 'পেমেন্ট পদ্ধতি: ক্যাশ অন ডেলিভারি (পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন)।' }}</span>
                            </div>

                            <button
                                type="submit"
                                class="w-full h-12 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white font-bold text-sm sm:text-base shadow-sm flex items-center justify-center gap-2 transition-colors cursor-pointer"
                                data-testid="qo-confirm-btn"
                            >
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                <span>{{ $isEn ? 'Confirm Order' : 'অর্ডার কনফার্ম করুন' }} — {{ \App\Support\DemoCatalog::formatBdt($this->grandTotal) }}</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
