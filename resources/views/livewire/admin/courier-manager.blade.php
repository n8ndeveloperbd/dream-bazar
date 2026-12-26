<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Courier Integrations</h1>
        <p class="text-xs text-[#777777]">Configure encrypted API credentials for Steadfast & Pathao, test connectivity, and view assigned parcels.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex gap-2">
        <button type="button" wire:click="$set('tab', 'steadfast')" class="h-9 px-4 rounded-full text-xs font-bold border cursor-pointer {{ $tab === 'steadfast' ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">Steadfast Courier</button>
        <button type="button" wire:click="$set('tab', 'pathao')" class="h-9 px-4 rounded-full text-xs font-bold border cursor-pointer {{ $tab === 'pathao' ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">Pathao Courier</button>
    </div>

    @if($tab === 'steadfast')
        <form wire:submit="saveSteadfast" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-base">Steadfast API Configuration</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $sfConfigured ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $sfConfigured ? 'Configured' : 'Unconfigured' }}</span>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Base URL</label>
                <input type="url" wire:model="sfBaseUrl" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">API Key {{ $sfConfigured ? '(Saved)' : '' }}</label>
                    <input type="password" wire:model="sfApiKey" placeholder="Enter Steadfast API Key" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Secret Key {{ $sfConfigured ? '(Saved)' : '' }}</label>
                    <input type="password" wire:model="sfSecretKey" placeholder="Enter Steadfast Secret Key" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
            </div>
            @if($sfStatusMessage)
                <div class="p-3 rounded-xl bg-[#F7F8F6] border border-gray-200 text-xs font-medium">{{ $sfStatusMessage }}</div>
            @endif
            <div class="flex gap-2">
                <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Credentials</button>
                <button type="button" wire:click="testSteadfast" class="h-10 px-5 rounded-xl border border-[#164B35] text-[#164B35] text-sm font-bold cursor-pointer">Test Connection</button>
            </div>
        </form>
    @else
        <form wire:submit="savePathao" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-base">Pathao Merchant API Configuration</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $ptConfigured ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $ptConfigured ? 'Configured' : 'Unconfigured' }}</span>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Base URL</label>
                <input type="url" wire:model="ptBaseUrl" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Client ID</label>
                    <input type="text" wire:model="ptClientId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Client Secret {{ $ptConfigured ? '(Saved)' : '' }}</label>
                    <input type="password" wire:model="ptClientSecret" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Merchant Username</label>
                    <input type="text" wire:model="ptUsername" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Merchant Password</label>
                    <input type="password" wire:model="ptPassword" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
            </div>
            @if($ptStatusMessage)
                <div class="p-3 rounded-xl bg-[#F7F8F6] border border-gray-200 text-xs font-medium">{{ $ptStatusMessage }}</div>
            @endif
            <div class="flex gap-2">
                <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Credentials</button>
                <button type="button" wire:click="testPathao" class="h-10 px-5 rounded-xl border border-[#164B35] text-[#164B35] text-sm font-bold cursor-pointer">Test Connection</button>
            </div>
        </form>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-100 font-bold text-sm">Recent {{ ucfirst($tab) }} Parcels</div>
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Tracking</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">COD</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($parcels as $p)
                    <tr>
                        <td class="px-5 py-3 font-bold text-[#164B35]">{{ $p->order_number }}</td>
                        <td class="px-5 py-3">{{ $p->customer_name }} ({{ $p->customer_phone }})</td>
                        <td class="px-5 py-3">{{ $p->tracking_code ?? '—' }}</td>
                        <td class="px-5 py-3 capitalize">{{ str_replace('_', ' ', $p->status) }}</td>
                        <td class="px-5 py-3 font-semibold">{{ \App\Support\DemoCatalog::formatBdt($p->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-[#777777]">No orders assigned to {{ ucfirst($tab) }} yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
