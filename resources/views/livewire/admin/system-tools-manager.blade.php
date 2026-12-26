<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">System Tools</h1>
        <p class="text-xs text-[#777777]">Universal hosting health diagnostics, safe cache maintenance, and application log inspection.</p>
    </div>

    @if($actionOutput)
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-mono">{{ $actionOutput }}</div>
    @endif

    <div class="flex gap-2">
        <button type="button" wire:click="$set('tab', 'backup')" class="h-9 px-4 rounded-full text-xs font-bold border cursor-pointer {{ $tab === 'backup' ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">Backup & Tools</button>
        <button type="button" wire:click="$set('tab', 'logs')" class="h-9 px-4 rounded-full text-xs font-bold border cursor-pointer {{ $tab === 'logs' ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">Application Logs ({{ $logSizeKb }} KB)</button>
    </div>

    @if($tab === 'backup')
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @include('admin.components.kpi-card', ['label' => 'PHP Version', 'value' => $phpVersion, 'icon' => 'wrench', 'accent' => 'green'])
            @include('admin.components.kpi-card', ['label' => 'Laravel Version', 'value' => $laravelVersion, 'icon' => 'layers', 'accent' => 'blue'])
            @include('admin.components.kpi-card', ['label' => 'Database Driver', 'value' => strtoupper($dbDriver), 'icon' => 'boxes', 'accent' => 'orange'])
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 space-y-3">
            <h2 class="font-bold text-sm">Maintenance & Cache Tools</h2>
            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="clearCache('cache')" class="h-9 px-4 rounded-xl bg-[#164B35] text-white text-xs font-bold cursor-pointer">Clear App Cache</button>
                <button type="button" wire:click="clearCache('view')" class="h-9 px-4 rounded-xl border border-gray-300 bg-white text-xs font-bold cursor-pointer">Clear Compiled Views</button>
                <button type="button" wire:click="clearCache('config')" class="h-9 px-4 rounded-xl border border-gray-300 bg-white text-xs font-bold cursor-pointer">Clear Config Cache</button>
                <button type="button" wire:click="clearCache('route')" class="h-9 px-4 rounded-xl border border-gray-300 bg-white text-xs font-bold cursor-pointer">Clear Route Cache</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 font-bold text-sm">Hosting Compatibility Diagnostics</div>
            <div class="divide-y divide-gray-100 text-xs">
                @foreach($hostingChecks as $check)
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <div>
                            <div class="font-bold text-[#202820]">{{ $check['label'] }}</div>
                            <div class="text-[#777777]">{{ $check['detail'] }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded font-bold uppercase {{ $check['ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $check['ok'] ? 'PASS' : strtoupper($check['level']) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                <span class="font-bold text-sm">Latest Log Lines (laravel.log)</span>
                <button type="button" wire:click="clearLogs" class="h-8 px-3 rounded-lg bg-rose-50 text-rose-700 text-xs font-bold cursor-pointer">Clear Log</button>
            </div>
            <div class="p-4 bg-[#0f1714] text-emerald-200 font-mono text-[11px] max-h-[500px] overflow-y-auto space-y-1">
                @forelse($logLines as $line)
                    <div class="break-all">{{ $line }}</div>
                @empty
                    <div class="text-white/60">Log file is empty.</div>
                @endforelse
            </div>
        </div>
    @endif
</div>
