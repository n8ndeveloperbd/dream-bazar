<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#202820]">Order Guard</h1>
            <p class="text-xs text-[#777777]">Order limits, duplicate phone detection, bot blocking, IP/phone blacklist, and AI auto-call provider setup.</p>
        </div>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['dashboard' => 'Guard Dashboard', 'limits' => 'Order Limit & Duplicates', 'fraud' => 'Fraud & Bot Block', 'blocks' => 'IP / Number Block', 'auto-call' => 'Auto Call (AI)'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200 text-[#202820] hover:border-[#164B35]' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'dashboard')
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @include('admin.components.kpi-card', ['label' => 'Blocked Phones', 'value' => $stats['blocked_phones'], 'icon' => 'phone-call', 'accent' => 'red'])
            @include('admin.components.kpi-card', ['label' => 'Blocked IPs', 'value' => $stats['blocked_ips'], 'icon' => 'shield-alert', 'accent' => 'orange'])
            @include('admin.components.kpi-card', ['label' => 'Duplicate Phones', 'value' => $stats['duplicate_phones'], 'icon' => 'users', 'accent' => 'blue'])
            @include('admin.components.kpi-card', ['label' => 'Orders On Hold', 'value' => $stats['held_orders'], 'icon' => 'clock', 'accent' => 'green'])
        </div>
    @elseif($tab === 'limits' || $tab === 'fraud')
        <form wire:submit="saveLimits" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-2xl space-y-4">
            <h2 class="text-base font-bold">{{ $tab === 'limits' ? 'Order Limit & Duplicate Detection' : 'Fraud Check & Bot Blocking' }}</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Max Orders Per Phone / Day</label>
                    <input type="number" min="1" max="50" wire:model="maxOrdersPerDay" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Duplicate Window (Hours)</label>
                    <input type="number" min="1" max="168" wire:model="duplicateWindowHours" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" wire:model="autoHoldDuplicates" class="accent-[#164B35]"> Auto-hold duplicate orders for manual review</label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" wire:model="botCheckEnabled" class="accent-[#164B35]"> Enable bot / rapid-submit protection</label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" wire:model="blockVpn" class="accent-[#164B35]"> Flag orders placed over known VPN ranges</label>
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white text-sm font-bold cursor-pointer">Save Rules</button>
        </form>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 font-bold text-sm">Detected Duplicate Phones in Database</div>
            <div class="divide-y divide-gray-100 text-sm">
                @forelse($duplicates as $dup)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <span class="font-semibold">{{ $dup->customer_phone }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">{{ $dup->order_count }} orders</span>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-[#777777] text-xs">No duplicate phone numbers detected in completed orders.</div>
                @endforelse
            </div>
        </div>
    @elseif($tab === 'blocks')
        <form wire:submit="addBlock" class="bg-white rounded-2xl border border-gray-200 p-5 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold mb-1">Type</label>
                <select wire:model="blockType" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                    <option value="phone">Phone</option>
                    <option value="ip">IP Address</option>
                </select>
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-bold mb-1">Value *</label>
                <input type="text" wire:model="blockValue" placeholder="017XXXXXXXX or 1.2.3.4" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-bold mb-1">Reason</label>
                <input type="text" wire:model="blockReason" placeholder="Repeated fake orders" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white text-sm font-bold cursor-pointer">Block</button>
        </form>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Type</th><th class="px-5 py-3">Value</th><th class="px-5 py-3">Reason</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($blocks as $b)
                        <tr>
                            <td class="px-5 py-3 uppercase font-bold text-xs">{{ $b->type }}</td>
                            <td class="px-5 py-3 font-semibold">{{ $b->value }}</td>
                            <td class="px-5 py-3 text-[#777777]">{{ $b->reason }}</td>
                            <td class="px-5 py-3"><button type="button" wire:click="toggleBlock({{ $b->id }})" class="px-2.5 py-0.5 rounded-full text-xs font-bold cursor-pointer {{ $b->is_active ? 'bg-rose-50 text-rose-700' : 'bg-gray-100 text-gray-600' }}">{{ $b->is_active ? 'Blocked' : 'Inactive' }}</button></td>
                            <td class="px-5 py-3 text-right"><button type="button" wire:click="deleteBlock({{ $b->id }})" class="text-red-600 text-xs font-semibold hover:underline cursor-pointer">Remove</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#777777]">No blocked IPs or phone numbers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <form wire:submit="saveAiCall" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold">AI Auto-Call Provider Integration</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $aiKeyConfigured && $aiCallEnabled ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $aiKeyConfigured && $aiCallEnabled ? 'Configured' : 'Unconfigured / Disabled' }}</span>
            </div>
            <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" wire:model="aiCallEnabled" class="accent-[#164B35]"> Enable automated AI order confirmation calls</label>
            <div>
                <label class="block text-xs font-bold mb-1">Provider</label>
                <select wire:model="aiProvider" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                    <option value="disabled">Disabled</option>
                    <option value="twilio">Twilio Voice</option>
                    <option value="vapi">Vapi AI</option>
                    <option value="custom_webhook">Custom Webhook Adapter</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">API Key / Secret {{ $aiKeyConfigured ? '(Configured — leave blank to keep)' : '' }}</label>
                <input type="password" wire:model="aiApiKey" placeholder="Enter provider API key" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save AI Settings</button>
        </form>
    @endif
</div>
