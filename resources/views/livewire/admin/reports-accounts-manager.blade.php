<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Reports & Accounts</h1>
        <p class="text-xs text-[#777777]">Profit dashboard, returns/RTO analysis, staff performance, P&L, and income/expense ledger.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['analytics' => 'Analytics (Visitors)', 'profit' => 'Profit Dashboard', 'returns' => 'Returns / RTO', 'staff' => 'Staff Performance', 'pnl' => 'Reports & P/L', 'expenses' => 'Expenses & Income'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if(in_array($tab, ['profit', 'pnl'], true))
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @include('admin.components.kpi-card', ['label' => 'Recognized Revenue', 'value' => '৳'.number_format($summary['delivered_revenue']), 'icon' => 'wallet', 'accent' => 'green'])
            @include('admin.components.kpi-card', ['label' => 'Manual Income', 'value' => '৳'.number_format($summary['manual_income']), 'icon' => 'trending-up', 'accent' => 'blue'])
            @include('admin.components.kpi-card', ['label' => 'Total Expenses', 'value' => '৳'.number_format($summary['manual_expenses']), 'icon' => 'receipt', 'accent' => 'red'])
            @include('admin.components.kpi-card', ['label' => 'Net Profit', 'value' => '৳'.number_format($summary['net_profit']), 'icon' => 'bar-chart-3', 'accent' => 'orange'])
        </div>
    @elseif($tab === 'analytics')
        <div class="bg-white rounded-2xl border border-gray-200 p-5 space-y-3">
            <h2 class="font-bold text-sm">Order Channel Breakdown (Live DB)</h2>
            <div class="grid sm:grid-cols-3 gap-3">
                @forelse($sources as $src)
                    <div class="p-4 rounded-xl bg-[#F7F8F6] border border-gray-200">
                        <div class="text-xs font-bold uppercase text-[#777777]">{{ $src->order_source }}</div>
                        <div class="text-2xl font-bold text-[#164B35]">{{ $src->cnt }} orders</div>
                        <div class="text-xs text-[#777777]">৳{{ number_format((float) $src->total_val) }}</div>
                    </div>
                @empty
                    <p class="text-sm text-[#777777]">No orders recorded yet.</p>
                @endforelse
            </div>
        </div>
    @elseif($tab === 'returns')
        <div class="grid grid-cols-3 gap-3">
            @include('admin.components.kpi-card', ['label' => 'Delivered Orders', 'value' => $summary['delivered_count'], 'icon' => 'check-circle', 'accent' => 'green'])
            @include('admin.components.kpi-card', ['label' => 'Returned (RTO)', 'value' => $summary['returned_count'], 'icon' => 'rotate-ccw', 'accent' => 'red'])
            @include('admin.components.kpi-card', ['label' => 'RTO Rate', 'value' => $summary['rto_rate'].'%', 'icon' => 'bar-chart-3', 'accent' => 'orange'])
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">
            @forelse($returns as $ret)
                <div class="px-5 py-3 flex justify-between text-sm"><span><strong>{{ $ret->order_number }}</strong> — {{ $ret->customer_name }}</span><span class="font-bold text-rose-700">৳{{ number_format($ret->total) }}</span></div>
            @empty
                <div class="p-8 text-center text-[#777777] text-sm">No returned orders found.</div>
            @endforelse
        </div>
    @elseif($tab === 'staff')
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Staff</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Assigned Orders</th><th class="px-5 py-3">Delivered</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($staff as $st)
                        <tr><td class="px-5 py-3 font-semibold">{{ $st['name'] }}</td><td class="px-5 py-3 text-[#777777]">{{ $st['email'] }}</td><td class="px-5 py-3 font-bold">{{ $st['assigned'] }}</td><td class="px-5 py-3 text-emerald-700 font-bold">{{ $st['delivered'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <form wire:submit="addTransaction" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Type</label><select wire:model="txType" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"><option value="expense">Expense</option><option value="income">Income</option></select></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Category *</label><input type="text" wire:model="txCategory" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Amount (৳) *</label><input type="number" step="0.01" wire:model="txAmount" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Note</label><input type="text" wire:model="txNote" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Record</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">
            @forelse($transactions as $tx)
                <div class="px-5 py-3 flex justify-between items-center text-sm">
                    <div><span class="uppercase text-[11px] font-bold px-2 py-0.5 rounded {{ $tx->type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $tx->type }}</span> <strong class="ml-1">{{ $tx->category }}</strong> <span class="text-xs text-[#777777]">{{ $tx->note }}</span></div>
                    <div class="flex items-center gap-3"><span class="font-bold">৳{{ number_format($tx->amount) }}</span><button type="button" wire:click="deleteTransaction({{ $tx->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>
                </div>
            @empty
                <div class="p-8 text-center text-[#777777] text-sm">No income/expense entries recorded yet.</div>
            @endforelse
        </div>
    @endif
</div>
