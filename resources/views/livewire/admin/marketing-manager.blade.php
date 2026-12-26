<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Marketing</h1>
        <p class="text-xs text-[#777777]">Coupons, homepage banners, landing pages, popup offers, and SMS campaigns.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['coupons' => 'Coupons', 'banners' => 'Banners (Slider)', 'landing-pages' => 'Landing Pages', 'popup-offers' => 'Popup Offer', 'sms-campaigns' => 'SMS Campaigns'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'coupons')
        <form wire:submit="saveCoupon" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Code *</label><input type="text" wire:model="couponCode" placeholder="SAVE10" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm uppercase"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Type</label><select wire:model="couponType" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"><option value="percent">Percent %</option><option value="fixed">Fixed ৳</option></select></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Value *</label><input type="number" wire:model="couponValue" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Min Order (৳)</label><input type="number" wire:model="couponMinOrder" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Expires</label><input type="date" wire:model="couponExpires" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-1 h-10 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Save</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($coupons as $c)<div class="px-5 py-3 flex justify-between text-sm"><div><span class="font-bold text-[#164B35]">{{ $c->code }}</span> — {{ $c->type === 'percent' ? $c->value.'%' : '৳'.$c->value }} off (Min ৳{{ $c->min_order_amount }})</div><button type="button" wire:click="deleteCoupon({{ $c->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No coupons yet.</div>@endforelse</div>
    @elseif($tab === 'banners')
        <form wire:submit="saveBanner" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Title *</label><input type="text" wire:model="bannerTitle" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Image Path</label><input type="text" wire:model="bannerImage" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-4"><label class="block text-xs font-bold mb-1">Target URL</label><input type="text" wire:model="bannerUrl" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Add Banner</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($banners as $b)<div class="px-5 py-3 flex justify-between items-center text-sm"><div class="flex items-center gap-3"><img src="{{ asset($b->desktop_image) }}" class="w-16 h-9 object-cover rounded"><div><div class="font-bold">{{ $b->title }}</div><div class="text-xs text-[#777777]">{{ $b->target_url }}</div></div></div><button type="button" wire:click="deleteBanner({{ $b->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No custom banners created yet.</div>@endforelse</div>
    @elseif($tab === 'landing-pages')
        <form wire:submit="saveLandingPage" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4"><label class="block text-xs font-bold mb-1">Title *</label><input type="text" wire:model="lpTitle" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-4"><label class="block text-xs font-bold mb-1">Product</label><select wire:model="lpProductId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"><option value="">Select...</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name_en }}</option>@endforeach</select></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">CTA</label><input type="text" wire:model="lpCta" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Create</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($landingPages as $lp)<div class="px-5 py-3 flex justify-between text-sm"><div><span class="font-bold">{{ $lp->title }}</span> <span class="text-xs text-[#777777]">/{{ $lp->slug }}</span></div><button type="button" wire:click="deleteLandingPage({{ $lp->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No landing pages yet.</div>@endforelse</div>
    @elseif($tab === 'popup-offers')
        <form wire:submit="savePopup" class="bg-white rounded-2xl border border-gray-200 p-5 space-y-3 max-w-2xl">
            <input type="text" wire:model="popupTitle" placeholder="Popup title *" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            <textarea wire:model="popupMessage" rows="2" placeholder="Offer message *" class="w-full p-3 rounded-xl border border-gray-300 text-sm"></textarea>
            <input type="text" wire:model="popupCoupon" placeholder="Coupon code (optional)" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Popup</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($popups as $pop)<div class="px-5 py-3 flex justify-between text-sm"><div><div class="font-bold">{{ $pop->title }}</div><div class="text-xs text-[#777777]">{{ $pop->message }}</div></div><button type="button" wire:click="deletePopup({{ $pop->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No popup offers yet.</div>@endforelse</div>
    @else
        <form wire:submit="saveSmsCampaign" class="bg-white rounded-2xl border border-gray-200 p-5 space-y-3 max-w-2xl">
            <input type="text" wire:model="smsTitle" placeholder="Campaign title *" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            <textarea wire:model="smsMessage" rows="3" placeholder="SMS body *" class="w-full p-3 rounded-xl border border-gray-300 text-sm"></textarea>
            <select wire:model="smsAudience" class="h-10 px-3 rounded-xl border border-gray-300 text-sm"><option value="all_customers">All Customers</option><option value="repeat_buyers">Repeat Buyers</option></select>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Save Draft Campaign</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($smsCampaigns as $sc)<div class="px-5 py-3 flex justify-between text-sm"><div><div class="font-bold">{{ $sc->title }} <span class="text-[11px] uppercase px-2 py-0.5 rounded bg-gray-100">{{ $sc->status }}</span></div><div class="text-xs text-[#777777]">{{ $sc->message }}</div></div><button type="button" wire:click="deleteSmsCampaign({{ $sc->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No SMS campaigns yet.</div>@endforelse</div>
    @endif
</div>
