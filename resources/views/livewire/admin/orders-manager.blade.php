@php
    $isEn = app()->getLocale() === 'en';
    $tabs = [
        'all' => $isEn ? 'All' : 'সব',
        'pending' => $isEn ? 'Pending' : 'পেন্ডিং',
        'incomplete' => $isEn ? 'Incomplete' : 'অসম্পূর্ণ',
        'confirmed' => $isEn ? 'Confirmed' : 'কনফার্মড',
        'processing' => $isEn ? 'Processing' : 'প্রসেসিং',
        'with_courier' => $isEn ? 'With Courier' : 'কুরিয়ারে',
        'delivered' => $isEn ? 'Delivered' : 'ডেলিভারড',
        'payments_to_verify' => $isEn ? 'Payments to Verify' : 'পেমেন্ট যাচাই',
        'on_hold' => $isEn ? 'On Hold' : 'হোল্ড',
        'cancelled' => $isEn ? 'Cancelled' : 'বাতিল',
        'returned' => $isEn ? 'Returned' : 'রিটার্নড',
    ];
@endphp

<div class="space-y-4">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#202820]">{{ $isEn ? 'Orders Management' : 'অর্ডার ম্যানেজমেন্ট' }}</h1>
            <p class="text-xs text-[#777777] mt-0.5">{{ $isEn ? 'Manage order lifecycle, bulk actions, phone orders, and printable invoices.' : 'অর্ডার স্ট্যাটাস, বাল্ক অ্যাকশন, ফোন অর্ডার ও ইনভয়েস প্রিন্ট পরিচালনা করুন।' }}</p>
        </div>

        @if(auth()->user()?->hasPermission('orders.create'))
            <button
                type="button"
                wire:click="openCreateModal"
                class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white text-sm font-bold shadow-xs transition-colors cursor-pointer"
            >
                <i data-lucide="phone-call" class="w-4 h-4"></i>
                <span>{{ $isEn ? 'New Phone Order' : 'নতুন ফোন অর্ডার' }}</span>
            </button>
        @endif
    </div>

    @if(session('orders_message'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
            {{ session('orders_message') }}
        </div>
    @endif

    {{-- Status Tabs --}}
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1">
        @foreach($tabs as $key => $label)
            <button
                type="button"
                wire:click="setTab('{{ $key }}')"
                class="shrink-0 inline-flex items-center gap-1.5 h-8.5 px-3 rounded-full text-xs font-semibold border transition-colors cursor-pointer {{ $tab === $key ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200 text-[#202820] hover:border-[#164B35]' }}"
            >
                <span>{{ $label }}</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold {{ $tab === $key ? 'bg-white/20 text-white' : 'bg-[#F7F8F6] text-[#777777]' }}">
                    {{ $tabCounts[$key] ?? 0 }}
                </span>
            </button>
        @endforeach
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl border border-gray-200 p-3.5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5">
        <div class="lg:col-span-2">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="{{ $isEn ? 'Search Order ID, phone, or name...' : 'অর্ডার আইডি, ফোন বা নাম...' }}"
                class="w-full h-9 px-3 rounded-lg bg-[#F7F8F6] border border-gray-200 text-xs sm:text-sm focus:outline-none focus:bg-white focus:border-[#164B35]"
            >
        </div>

        <select wire:model.live="paymentFilter" class="h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-xs sm:text-sm">
            <option value="">{{ $isEn ? 'All Payments' : 'সব পেমেন্ট' }}</option>
            <option value="unpaid">Unpaid</option>
            <option value="pending_verification">Pending Verification</option>
            <option value="paid">Paid</option>
            <option value="refunded">Refunded</option>
        </select>

        <select wire:model.live="courierFilter" class="h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-xs sm:text-sm">
            <option value="">{{ $isEn ? 'All Couriers' : 'সব কুরিয়ার' }}</option>
            <option value="Steadfast">Steadfast</option>
            <option value="Pathao">Pathao</option>
        </select>

        <input type="date" wire:model.live="dateFrom" class="h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-xs" aria-label="From date">
        <div class="flex items-center gap-1.5">
            <input type="date" wire:model.live="dateTo" class="flex-1 min-w-0 h-9 px-2.5 rounded-lg bg-[#F7F8F6] border border-gray-200 text-xs" aria-label="To date">
            <button type="button" wire:click="clearFilters" class="h-9 px-2.5 rounded-lg border border-gray-200 text-xs font-semibold hover:bg-[#F7F8F6] cursor-pointer">↺</button>
        </div>
    </div>

    {{-- Bulk Action Bar --}}
    @if(!empty($selected) && auth()->user()?->hasPermission('orders.status'))
        <div class="bg-[#103A2A] text-white rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
            <span class="font-bold">{{ count($selected) }} {{ $isEn ? 'orders selected' : 'টি অর্ডার নির্বাচিত' }}</span>
            <div class="flex items-center gap-2">
                <select wire:model="bulkStatus" class="h-8 px-2.5 rounded-lg bg-white text-[#202820] text-xs font-semibold">
                    <option value="">{{ $isEn ? 'Change status to...' : 'স্ট্যাটাস নির্বাচন করুন...' }}</option>
                    @foreach($statuses as $stKey => $stMeta)
                        <option value="{{ $stKey }}">{{ $isEn ? $stMeta['label_en'] : $stMeta['label_bn'] }}</option>
                    @endforeach
                </select>
                <button type="button" wire:click="applyBulkStatus" class="h-8 px-3 rounded-lg bg-[#F58232] hover:bg-[#DE6F22] font-bold cursor-pointer">
                    {{ $isEn ? 'Apply' : 'প্রয়োগ করুন' }}
                </button>
            </div>
        </div>
    @endif

    {{-- Orders Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3 w-8"></th>
                        <th class="px-4 py-3 font-semibold">{{ $isEn ? 'Order' : 'অর্ডার' }}</th>
                        <th class="px-4 py-3 font-semibold">{{ $isEn ? 'Customer' : 'গ্রাহক' }}</th>
                        <th class="px-4 py-3 font-semibold">{{ $isEn ? 'Source / Zone' : 'উৎস / জোন' }}</th>
                        <th class="px-4 py-3 font-semibold">{{ $isEn ? 'Total' : 'মোট' }}</th>
                        <th class="px-4 py-3 font-semibold">{{ $isEn ? 'Status' : 'স্ট্যাটাস' }}</th>
                        <th class="px-4 py-3 font-semibold text-right">{{ $isEn ? 'Actions' : 'অ্যাকশন' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#F7F8F6]/60" wire:key="admin-order-{{ $order->id }}">
                            <td class="px-4 py-3">
                                <input type="checkbox" wire:model.live="selected" value="{{ $order->id }}" class="accent-[#164B35] rounded">
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#164B35]">{{ $order->order_number }}</div>
                                <div class="text-[11px] text-[#777777]">{{ $order->created_at?->format('d M, h:i A') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#202820]">{{ $order->customer_name }}</div>
                                <div class="text-[11px] text-[#777777]">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-xs font-semibold capitalize">{{ $order->order_source }}</div>
                                <div class="text-[11px] text-[#777777]">{{ str_replace('_', ' ', $order->delivery_zone) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#202820]">{{ \App\Support\DemoCatalog::formatBdt($order->total) }}</div>
                                <div class="text-[11px] text-[#777777] capitalize">{{ str_replace('_', ' ', $order->payment_status) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ \App\Support\OrderLifecycle::badgeClass($order->status) }}">
                                    {{ \App\Support\OrderLifecycle::label($order->status) }}
                                </span>
                                @if($order->courier_name)
                                    <div class="text-[10px] text-[#777777] mt-0.5">{{ $order->courier_name }} {{ $order->tracking_code ? '· '.$order->tracking_code : '' }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button
                                    type="button"
                                    wire:click="openOrder({{ $order->id }})"
                                    class="h-8 px-2.5 rounded-lg border border-[#164B35]/30 text-[#164B35] hover:bg-[#164B35] hover:text-white text-xs font-semibold transition-colors cursor-pointer"
                                >
                                    {{ $isEn ? 'Manage' : 'বিস্তারিত' }}
                                </button>
                                <a
                                    href="{{ route('admin.orders.invoice', $order->id) }}"
                                    target="_blank"
                                    class="inline-flex items-center h-8 px-2.5 rounded-lg border border-gray-200 text-[#202820] hover:bg-[#F7F8F6] text-xs font-semibold"
                                >
                                    {{ $isEn ? 'Invoice' : 'ইনভয়েস' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-[#777777]">
                                {{ $isEn ? 'No orders match your current filters.' : 'এই ফিল্টারে কোনো অর্ডার পাওয়া যায়নি।' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $orders->links() }}</div>
        @endif
    </div>

    {{-- Order Detail / Edit Modal --}}
    @if($activeOrder)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true">
            <div wire:click="closeOrder" class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>
            <div class="relative w-full max-w-3xl max-h-[90vh] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">
                <div class="px-5 py-4 bg-[#103A2A] text-white flex items-center justify-between">
                    <div>
                        <h2 class="font-bold text-base">{{ $activeOrder->order_number }} — {{ $activeOrder->customer_name }}</h2>
                        <p class="text-[11px] text-white/75">{{ $activeOrder->created_at?->format('d M Y, h:i A') }} · {{ ucfirst($activeOrder->order_source) }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.orders.invoice', $activeOrder->id) }}" target="_blank" class="h-8 px-3 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-semibold flex items-center">Print Invoice</a>
                        <button type="button" wire:click="closeOrder" class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center cursor-pointer">×</button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-5 text-sm">
                    {{-- Status Transition Card --}}
                    @if(auth()->user()?->hasPermission('orders.status'))
                        <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200 space-y-3">
                            <div class="text-xs font-bold uppercase text-[#777777]">{{ $isEn ? 'Update Order Status (Lifecycle Validated)' : 'অর্ডার স্ট্যাটাস পরিবর্তন' }}</div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                                <select wire:model="newStatus" class="sm:col-span-4 h-9 px-3 rounded-lg bg-white border border-gray-300 text-xs font-semibold">
                                    <option value="{{ $activeOrder->status }}">{{ \App\Support\OrderLifecycle::label($activeOrder->status) }} (current)</option>
                                    @foreach(\App\Support\OrderLifecycle::nextStatuses($activeOrder->status) as $next)
                                        <option value="{{ $next }}">{{ \App\Support\OrderLifecycle::label($next) }}</option>
                                    @endforeach
                                </select>
                                <input type="text" wire:model="statusNote" placeholder="Optional note..." class="sm:col-span-5 h-9 px-3 rounded-lg bg-white border border-gray-300 text-xs">
                                <button type="button" wire:click="changeOrderStatus" class="sm:col-span-3 h-9 rounded-lg bg-[#F58232] hover:bg-[#DE6F22] text-white text-xs font-bold cursor-pointer">
                                    {{ $isEn ? 'Update Status' : 'আপডেট করুন' }}
                                </button>
                            </div>
                            @error('newStatus') <p class="text-xs text-red-600 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Editable Customer / Delivery / Courier Details --}}
                    <form wire:submit="saveOrderEdits" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Customer Name</label>
                            <input type="text" wire:model="editCustomerName" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Phone</label>
                            <input type="text" wire:model="editCustomerPhone" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold mb-1">Delivery Address</label>
                            <input type="text" wire:model="editAddress" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Delivery Zone</label>
                            <select wire:model="editZone" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                                @foreach($zones as $zone)
                                    <option value="{{ $zone['key'] }}">{{ $zone['label_en'] }} (৳{{ $zone['charge'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Payment Status</label>
                            <select wire:model="editPaymentStatus" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                                <option value="unpaid">Unpaid</option>
                                <option value="pending_verification">Pending Verification</option>
                                <option value="paid">Paid</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Courier</label>
                            <input type="text" wire:model="editCourierName" placeholder="Steadfast / Pathao" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Tracking Code</label>
                            <input type="text" wire:model="editTrackingCode" placeholder="ST-XXXXXX" class="w-full h-9 px-3 rounded-lg border border-gray-300 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold mb-1">Internal Notes (Staff Only)</label>
                            <textarea wire:model="editInternalNotes" rows="2" class="w-full p-2.5 rounded-lg border border-gray-300 text-xs"></textarea>
                        </div>
                        @if(auth()->user()?->hasPermission('orders.edit'))
                            <div class="sm:col-span-2 text-right">
                                <button type="submit" class="h-9 px-4 rounded-lg bg-[#164B35] hover:bg-[#103A2A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                            </div>
                        @endif
                    </form>

                    {{-- Status History Timeline --}}
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-xs font-bold uppercase text-[#777777] mb-2.5">Status Audit History</h3>
                        <div class="space-y-2">
                            @forelse($activeOrder->statusHistories as $hist)
                                <div class="flex items-center justify-between gap-2 text-xs p-2.5 rounded-lg bg-[#F7F8F6]">
                                    <div>
                                        <span class="font-bold text-[#164B35]">{{ $hist->from_status ? ucfirst($hist->from_status).' → ' : '' }}{{ ucfirst($hist->to_status) }}</span>
                                        <span class="text-[#777777]">· {{ $hist->note }}</span>
                                    </div>
                                    <span class="text-[#777777] shrink-0">{{ $hist->changedBy?->name ?? 'System' }} · {{ $hist->created_at?->diffForHumans() }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-[#777777]">No status history yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- New Phone Order Modal --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div wire:click="$set('showCreateModal', false)" class="absolute inset-0 bg-black/50"></div>
            <form wire:submit="createPhoneOrder" class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-4 bg-[#164B35] text-white flex items-center justify-between">
                    <h2 class="font-bold">Create New Phone Order</h2>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="w-8 h-8 rounded-lg bg-white/15 cursor-pointer">×</button>
                </div>
                <div class="p-5 space-y-3 text-xs sm:text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Customer Name *</label>
                            <input type="text" wire:model="createName" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                            @error('createName') <p class="text-xs text-red-600 mt-0.5">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Mobile *</label>
                            <input type="tel" wire:model="createPhone" placeholder="017XXXXXXXX" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                            @error('createPhone') <p class="text-xs text-red-600 mt-0.5">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Delivery Address *</label>
                        <input type="text" wire:model="createAddress" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                        @error('createAddress') <p class="text-xs text-red-600 mt-0.5">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Delivery Zone</label>
                            <select wire:model="createZone" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                                @foreach($zones as $zone)
                                    <option value="{{ $zone['key'] }}">{{ $zone['label_en'] }} (৳{{ $zone['charge'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Source</label>
                            <select wire:model="createSource" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                                <option value="phone">Phone</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="facebook">Facebook</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-bold mb-1">Product *</label>
                            <select wire:model="createProductId" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}">{{ $prod->name_en }} (৳{{ $prod->price }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Qty</label>
                            <input type="number" min="1" max="50" wire:model="createQty" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Notes</label>
                        <input type="text" wire:model="createNotes" class="w-full h-9 px-3 rounded-lg border border-gray-300">
                    </div>
                </div>
                <div class="px-5 py-3 bg-[#F7F8F6] border-t border-gray-200 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showCreateModal', false)" class="h-9 px-4 rounded-lg border border-gray-300 bg-white text-xs font-semibold cursor-pointer">Cancel</button>
                    <button type="submit" class="h-9 px-4 rounded-lg bg-[#F58232] hover:bg-[#DE6F22] text-white text-xs font-bold cursor-pointer">Create Order</button>
                </div>
            </form>
        </div>
    @endif
</div>
