<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Sales Booster</h1>
        <p class="text-xs text-[#777777]">Create order bumps, combo offers, and free delivery threshold rules.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['order-bump' => 'Order Bump', 'combo-offer' => 'Combo Offer', 'free-delivery' => 'Free Delivery'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    <form wire:submit="save" class="bg-white rounded-2xl border border-gray-200 p-5 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-4">
            <label class="block text-xs font-bold mb-1">Offer Title *</label>
            <input type="text" wire:model="title" placeholder="e.g. Free Delivery over ৳2,000" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-xs font-bold mb-1">Product (optional)</label>
            <select wire:model="productId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                <option value="">Any / All</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold mb-1">Offer Price (৳)</label>
            <input type="number" wire:model="offerPrice" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold mb-1">Min Order (৳)</label>
            <input type="number" wire:model="minOrderAmount" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <button type="submit" class="sm:col-span-1 h-10 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Add</button>
    </form>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Product</th><th class="px-5 py-3">Offer Price</th><th class="px-5 py-3">Min Order</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($boosters as $b)
                    <tr>
                        <td class="px-5 py-3 font-semibold">{{ $b->title }}</td>
                        <td class="px-5 py-3 text-[#777777]">{{ $b->product?->name_en ?? 'All' }}</td>
                        <td class="px-5 py-3">{{ $b->offer_price ? '৳'.$b->offer_price : '—' }}</td>
                        <td class="px-5 py-3">{{ $b->min_order_amount ? '৳'.$b->min_order_amount : '—' }}</td>
                        <td class="px-5 py-3"><button type="button" wire:click="toggle({{ $b->id }})" class="px-2.5 py-0.5 rounded-full text-xs font-bold cursor-pointer {{ $b->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $b->is_active ? 'Active' : 'Paused' }}</button></td>
                        <td class="px-5 py-3 text-right"><button type="button" wire:click="delete({{ $b->id }})" class="text-red-600 text-xs font-semibold hover:underline cursor-pointer">Delete</button></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-[#777777]">No offers created for this section yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
