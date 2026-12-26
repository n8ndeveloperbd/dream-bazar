<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Purchases & Suppliers</h1>
        <p class="text-xs text-[#777777]">Manage suppliers, purchase invoices, and transactional stock in/out history.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['list' => 'Purchases', 'new' => 'New Purchase', 'suppliers' => 'Suppliers', 'stock' => 'Stock In / Out'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'list')
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Invoice</th><th class="px-5 py-3">Supplier</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Paid</th><th class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($purchases as $pur)
                        <tr>
                            <td class="px-5 py-3 font-bold text-[#164B35]">{{ $pur->invoice_number }}</td>
                            <td class="px-5 py-3">{{ $pur->supplier?->name }}</td>
                            <td class="px-5 py-3">{{ $pur->purchase_date?->format('d M Y') }}</td>
                            <td class="px-5 py-3 font-semibold">৳{{ number_format($pur->total_amount) }}</td>
                            <td class="px-5 py-3">৳{{ number_format($pur->paid_amount) }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-bold text-emerald-700">{{ $pur->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#777777]">No purchase invoices recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($tab === 'new')
        <form wire:submit="createPurchase" class="bg-white rounded-2xl border border-gray-200 p-5 max-w-2xl space-y-4">
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Supplier *</label>
                    <select wire:model="purSupplierId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                        <option value="">Select supplier...</option>
                        @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Product *</label>
                    <select wire:model="purProductId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                        @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name_en }} (Stock: {{ $p->stock_quantity }})</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-bold mb-1">Quantity *</label><input type="number" min="1" wire:model="purQty" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Unit Cost (৳) *</label><input type="number" min="0" step="0.01" wire:model="purUnitCost" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Paid Amount (৳)</label><input type="number" min="0" step="0.01" wire:model="purPaidAmount" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Notes</label><input type="text" wire:model="purNotes" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Purchase & Receive Stock</button>
        </form>
    @elseif($tab === 'suppliers')
        <form wire:submit="saveSupplier" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Name *</label><input type="text" wire:model="supName" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Phone</label><input type="text" wire:model="supPhone" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-4"><label class="block text-xs font-bold mb-1">Address</label><input type="text" wire:model="supAddress" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Add Supplier</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">
            @forelse($suppliers as $s)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div><span class="font-bold">{{ $s->name }}</span> <span class="text-xs text-[#777777]">{{ $s->phone }} {{ $s->address ? '· '.$s->address : '' }}</span></div>
                    <button type="button" wire:click="deleteSupplier({{ $s->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button>
                </div>
            @empty
                <div class="p-8 text-center text-[#777777] text-sm">No suppliers added yet.</div>
            @endforelse
        </div>
    @else
        <form wire:submit="adjustStock" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label class="block text-xs font-bold mb-1">Product</label>
                <select wire:model="adjProductId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                    @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name_en }} ({{ $p->stock_quantity }})</option>@endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold mb-1">Type</label>
                <select wire:model="adjType" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"><option value="in">Stock In</option><option value="out">Stock Out</option><option value="adjustment">Adjustment</option></select>
            </div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Qty</label><input type="number" min="1" wire:model="adjQty" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Note</label><input type="text" wire:model="adjNote" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Apply</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Qty</th><th class="px-5 py-3">Balance After</th><th class="px-5 py-3">Reference</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($movements as $m)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $m->product?->name_en }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-bold">{{ $m->type }}</td>
                            <td class="px-5 py-3 font-bold {{ $m->quantity < 0 ? 'text-rose-600' : 'text-emerald-700' }}">{{ $m->quantity > 0 ? '+'.$m->quantity : $m->quantity }}</td>
                            <td class="px-5 py-3">{{ $m->balance_after }}</td>
                            <td class="px-5 py-3 text-xs text-[#777777]">{{ $m->reference }} · {{ $m->note }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#777777]">No stock movements recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
