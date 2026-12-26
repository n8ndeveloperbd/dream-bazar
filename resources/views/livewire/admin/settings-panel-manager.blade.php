<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">{{ ucfirst($section) }} Configuration</h1>
        <p class="text-xs text-[#777777]">All values are persisted in the database; API keys, tokens, and passwords are stored encrypted.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach($tabs as $key => $meta)
            <button
                type="button"
                wire:click="setTab('{{ $key }}')"
                class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $key ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200 text-[#202820] hover:border-[#164B35]' }}"
            >
                {{ $meta['title'] }}
            </button>
        @endforeach
    </div>

    <form wire:submit="save" class="bg-white rounded-2xl border border-gray-200 p-6 max-w-3xl space-y-4">
        <h2 class="text-base font-bold text-[#202820]">{{ $activeTab['title'] }}</h2>
        <div class="space-y-4">
            @foreach($activeTab['fields'] as $field)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-[#202820]">{{ $field['label'] }}</label>
                        @if($field['encrypt'])
                            <span class="text-[11px] font-bold {{ !empty($configuredFlags[$field['key']]) ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ !empty($configuredFlags[$field['key']]) ? 'Configured (Encrypted)' : 'Not configured' }}
                            </span>
                        @endif
                    </div>

                    @if($field['type'] === 'textarea')
                        <textarea wire:model="values.{{ $field['key'] }}" rows="3" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]"></textarea>
                    @else
                        <input
                            type="{{ $field['type'] }}"
                            wire:model="values.{{ $field['key'] }}"
                            placeholder="{{ $field['encrypt'] && !empty($configuredFlags[$field['key']]) ? 'Leave blank to keep existing secret' : '' }}"
                            class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#164B35]"
                        >
                    @endif
                </div>
            @endforeach
        </div>
        <button type="submit" class="h-10 px-6 rounded-xl bg-[#164B35] hover:bg-[#103A2A] text-white text-sm font-bold cursor-pointer">
            Save Settings
        </button>
    </form>
</div>
