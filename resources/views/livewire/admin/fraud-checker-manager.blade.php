<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Fraud Checker</h1>
        <p class="text-xs text-[#777777]">Check customer phone history, configure auto-hold rules, and connect external courier fraud APIs.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['check' => 'Check a Number', 'auto-hold' => 'Auto Hold Rules', 'api-setup' => 'API Setup'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200 text-[#202820]' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'check')
        <form wire:submit="checkNumber" class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold mb-1">Customer Mobile Number (BD)</label>
                <input type="tel" wire:model="phone" placeholder="01711223344" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full sm:w-auto h-10 px-5 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white text-sm font-bold cursor-pointer">Check Number</button>
        </form>

        @if($lastResult)
            <div class="bg-white rounded-2xl border border-gray-200 p-5 space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-base">{{ $lastResult['phone'] }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $lastResult['status'] === 'flagged' ? 'bg-rose-50 text-rose-700' : ($lastResult['status'] === 'clean' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800') }}">{{ $lastResult['status'] }}</span>
                </div>
                <p class="text-[#202820]">{{ $lastResult['summary'] }}</p>
                <p class="text-xs text-[#777777]">Source: {{ $lastResult['provider'] }} · Success rate: {{ $lastResult['success_rate'] !== null ? $lastResult['success_rate'].'%' : 'N/A' }}</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 font-bold text-sm">Recent Checks</div>
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Phone</th><th class="px-5 py-3">Source</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Summary</th><th class="px-5 py-3">Checked</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($history as $h)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $h->phone }}</td>
                            <td class="px-5 py-3">{{ $h->provider }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-bold">{{ $h->status }}</td>
                            <td class="px-5 py-3 text-xs text-[#777777]">{{ $h->summary }}</td>
                            <td class="px-5 py-3 text-xs text-[#777777]">{{ $h->checked_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#777777]">No fraud checks recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($tab === 'auto-hold')
        <form wire:submit="saveAutoHold" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-xl space-y-4">
            <label class="flex items-center gap-2 text-sm font-semibold cursor-pointer"><input type="checkbox" wire:model="autoHoldEnabled" class="accent-[#164B35]"> Automatically hold risky orders for manual confirmation</label>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Min Delivery Success Rate (%)</label>
                    <input type="number" min="0" max="100" wire:model="minSuccessRate" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Flag After Returns >=</label>
                    <input type="number" min="1" max="20" wire:model="minReturnCount" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                </div>
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Rules</button>
        </form>
    @else
        <form wire:submit="saveApiSetup" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-sm">External Courier Fraud API</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $apiKeyConfigured ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $apiKeyConfigured ? 'Credentials Stored' : 'Not Configured' }}</span>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Provider Adapter</label>
                <select wire:model="provider" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                    <option value="unconfigured">Internal History Only (Unconfigured)</option>
                    <option value="bdcourier">BD Courier Fraud API</option>
                    <option value="custom_rest">Custom REST Provider</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">API Base URL</label>
                <input type="url" wire:model="apiBaseUrl" placeholder="https://api.example.com/v1" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">API Key {{ $apiKeyConfigured ? '(Configured — leave blank to keep)' : '' }}</label>
                <input type="password" wire:model="apiKey" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Encrypted API Setup</button>
        </form>
    @endif
</div>
