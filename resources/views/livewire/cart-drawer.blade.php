@php $isEn = app()->getLocale() === 'en'; @endphp

<div>
    @if($open)
        <div class="fixed inset-0 z-[60] flex justify-end" role="dialog" aria-modal="true" aria-label="{{ $isEn ? 'Shopping Cart' : 'শপিং কার্ট' }}" data-testid="cart-drawer">
            <div wire:click="closeDrawer" class="absolute inset-0 bg-black/45 backdrop-blur-[1px]"></div>

            <aside class="relative w-full max-w-md h-full bg-white shadow-2xl flex flex-col">
                {{-- Header --}}
                <div class="px-5 py-4 bg-[#164B35] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="shopping-cart" class="w-5 h-5 text-[#F58232]"></i>
                        <h2 class="text-base font-bold">
                            {{ $showCheckoutSummary ? ($isEn ? 'Confirm COD Order' : 'অর্ডার কনফার্ম করুন') : ($isEn ? 'Your Cart' : 'আপনার কার্ট') }}
                            @if(!$showCheckoutSummary && $totalCount > 0)
                                <span class="text-white/80 text-sm font-normal">({{ $totalCount }})</span>
                            @endif
                        </h2>
                    </div>
                    <button type="button" wire:click="closeDrawer" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center cursor-pointer" aria-label="Close cart">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="flex-1 overflow-y-auto p-5">
                    @if($confirmedOrder)
                        <div class="text-center py-8 space-y-4">
                            <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                                <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-xl font-bold text-[#164B35]">
                                {{ $isEn ? 'Order Confirmed!' : 'অর্ডার সফলভাবে গ্রহণ করা হয়েছে!' }}
                            </h3>
                            <p class="text-sm text-[#777777]">
                                {{ $isEn ? 'Order ID:' : 'অর্ডার আইডি:' }}
                                <span class="font-bold text-[#202820]">{{ $confirmedOrder['order_id'] }}</span>
                            </p>
                            <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 text-left text-sm space-y-1.5">
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Customer:' : 'গ্রাহক:' }}</span><span class="font-semibold">{{ $confirmedOrder['customer_name'] }}</span></div>
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Total (COD):' : 'সর্বমোট (COD):' }}</span><span class="font-bold text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($confirmedOrder['total']) }}</span></div>
                            </div>
                            <div class="flex flex-col gap-2 pt-2">
                                <a href="{{ route('orders.track', ['order_id' => $confirmedOrder['order_id'], 'phone' => $confirmedOrder['phone']]) }}" class="h-10 rounded-xl bg-[#164B35] text-white text-sm font-semibold flex items-center justify-center">
                                    {{ $isEn ? 'Track This Order' : 'অর্ডার ট্র্যাক করুন' }}
                                </a>
                                <button type="button" wire:click="closeDrawer" class="h-10 rounded-xl border border-gray-200 text-sm font-semibold cursor-pointer">
                                    {{ $isEn ? 'Continue Shopping' : 'শপিং চালিয়ে যান' }}
                                </button>
                            </div>
                        </div>
                    @elseif($showCheckoutSummary)
                        <form wire:submit="placeCartOrder" class="space-y-4">
                            <button type="button" wire:click="backToCart" class="inline-flex items-center gap-1 text-xs font-semibold text-[#164B35] hover:underline cursor-pointer">
                                ← {{ $isEn ? 'Back to cart' : 'কার্টে ফিরে যান' }}
                            </button>

                            <div>
                                <label class="block text-xs font-bold mb-1">{{ $isEn ? 'Full Name *' : 'আপনার নাম *' }}</label>
                                <input type="text" wire:model="customerName" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]" placeholder="{{ $isEn ? 'e.g. Rashed Karim' : 'যেমন: রাশেদ করিম' }}">
                                @error('customerName') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1">{{ $isEn ? 'Mobile Number *' : 'মোবাইল নম্বর *' }}</label>
                                <input type="tel" wire:model="customerPhone" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]" placeholder="017XXXXXXXX">
                                @error('customerPhone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1">{{ $isEn ? 'Full Delivery Address *' : 'সম্পূর্ণ ডেলিভারি ঠিকানা *' }}</label>
                                <textarea wire:model="deliveryAddress" rows="2" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]" placeholder="{{ $isEn ? 'House, Road, Area, Thana, District' : 'বাসা, রোড, এলাকা, থানা ও জেলা' }}"></textarea>
                                @error('deliveryAddress') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1.5">{{ $isEn ? 'Delivery Zone' : 'ডেলিভারি এরিয়া' }}</label>
                                <div class="space-y-2">
                                    @foreach($zones as $zone)
                                        <label class="flex items-center justify-between p-2.5 rounded-xl border cursor-pointer {{ $deliveryZone === $zone['key'] ? 'border-[#164B35] bg-[#164B35]/5' : 'border-gray-200' }}">
                                            <span class="flex items-center gap-2 text-xs font-semibold">
                                                <input type="radio" wire:model.live="deliveryZone" value="{{ $zone['key'] }}" class="accent-[#164B35]">
                                                <span>{{ $isEn ? $zone['label_en'] : $zone['label_bn'] }}</span>
                                            </span>
                                            <span class="text-xs font-bold text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($zone['charge']) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#F7F8F6] border border-gray-200 text-sm space-y-1.5">
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Subtotal' : 'সাবটোটাল' }}</span><span class="font-semibold">{{ \App\Support\DemoCatalog::formatBdt($this->subtotal) }}</span></div>
                                <div class="flex justify-between"><span class="text-[#777777]">{{ $isEn ? 'Delivery' : 'ডেলিভারি চার্জ' }}</span><span class="font-semibold">{{ \App\Support\DemoCatalog::formatBdt($this->deliveryCharge) }}</span></div>
                                <div class="flex justify-between pt-1.5 border-t border-gray-200 font-bold text-base"><span>{{ $isEn ? 'Total' : 'সর্বমোট' }}</span><span class="text-[#164B35]">{{ \App\Support\DemoCatalog::formatBdt($this->subtotal + $this->deliveryCharge) }}</span></div>
                            </div>

                            <button type="submit" class="w-full h-11 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white font-bold text-sm cursor-pointer">
                                {{ $isEn ? 'Confirm Cash on Delivery Order' : 'ক্যাশ অন ডেলিভারিতে অর্ডার কনফার্ম করুন' }}
                            </button>
                        </form>
                    @elseif(empty($items))
                        <div class="h-full flex flex-col items-center justify-center text-center py-16">
                            <div class="w-16 h-16 rounded-full bg-[#F7F8F6] text-[#777777] flex items-center justify-center mb-3">
                                <i data-lucide="shopping-bag" class="w-7 h-7"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#202820]">{{ $isEn ? 'Your cart is empty' : 'আপনার কার্টটি খালি' }}</h3>
                            <p class="text-xs sm:text-sm text-[#777777] mt-1">{{ $isEn ? 'Add your favorite products to get started.' : 'পছন্দের পণ্য কার্টে যোগ করুন।' }}</p>
                            <a href="{{ route('products.index') }}" class="mt-4 h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-semibold inline-flex items-center">
                                {{ $isEn ? 'Browse Products' : 'পণ্য দেখুন' }}
                            </a>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($items as $item)
                                <div class="flex gap-3 p-3 rounded-xl bg-[#F7F8F6] border border-gray-200/80" wire:key="cart-item-{{ $item['id'] }}">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $isEn ? $item['name_en'] : $item['name_bn'] }}" class="w-16 h-16 rounded-lg object-cover bg-white shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('products.show', $item['slug']) }}" class="text-sm font-semibold text-[#202820] hover:text-[#164B35] line-clamp-2 leading-snug">
                                            {{ $isEn ? $item['name_en'] : $item['name_bn'] }}
                                        </a>
                                        <div class="text-sm font-bold text-[#164B35] mt-1">
                                            {{ \App\Support\DemoCatalog::formatBdt($item['price']) }}
                                        </div>
                                        <div class="flex items-center justify-between mt-2">
                                            <div class="inline-flex items-center rounded-lg border border-gray-300 bg-white overflow-hidden">
                                                <button type="button" wire:click="decrement({{ (int) $item['id'] }})" class="w-7 h-7 flex items-center justify-center hover:bg-gray-100 cursor-pointer">−</button>
                                                <span class="w-8 text-center text-xs font-bold">{{ (int) $item['qty'] }}</span>
                                                <button type="button" wire:click="increment({{ (int) $item['id'] }})" class="w-7 h-7 flex items-center justify-center hover:bg-gray-100 cursor-pointer">+</button>
                                            </div>
                                            <button type="button" wire:click="remove({{ (int) $item['id'] }})" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">
                                                {{ $isEn ? 'Remove' : 'মুছুন' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Footer --}}
                @if(!$confirmedOrder && !$showCheckoutSummary && !empty($items))
                    <div class="p-5 border-t border-gray-200 bg-white space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-[#777777] font-medium">{{ $isEn ? 'Subtotal' : 'সাবটোটাল' }}</span>
                            <span class="text-lg font-bold text-[#164B35]" data-testid="cart-subtotal">{{ \App\Support\DemoCatalog::formatBdt($this->subtotal) }}</span>
                        </div>
                        <p class="text-[11px] text-[#777777]">{{ $isEn ? 'Delivery charge calculated at checkout. Cash on Delivery available.' : 'চেকআউটে ডেলিভারি চার্জ যুক্ত হবে। সারা দেশে ক্যাশ অন ডেলিভারি।' }}</p>
                        <button
                            type="button"
                            wire:click="proceedToCheckout"
                            class="w-full h-11 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white font-bold text-sm flex items-center justify-center gap-2 transition-colors cursor-pointer"
                        >
                            <span>{{ $isEn ? 'Proceed to Checkout' : 'চেকআউট করুন' }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif
            </aside>
        </div>
    @endif
</div>
