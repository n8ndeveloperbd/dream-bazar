<?php

namespace App\Livewire\Admin;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class PurchasesManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'list';

    // Supplier form
    public string $supName = '';
    public string $supPhone = '';
    public string $supEmail = '';
    public string $supAddress = '';

    // New Purchase form
    public ?int $purSupplierId = null;
    public ?int $purProductId = null;
    public int $purQty = 10;
    public float $purUnitCost = 0;
    public float $purPaidAmount = 0;
    public string $purNotes = '';

    // Stock adjustment form
    public ?int $adjProductId = null;
    public string $adjType = 'in';
    public int $adjQty = 1;
    public string $adjNote = '';

    public function mount(string $initialTab = 'list'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $this->purSupplierId = Supplier::value('id');
        $this->purProductId = Product::value('id');
        $this->adjProductId = Product::value('id');
    }

    public function saveSupplier(): void
    {
        abort_unless(auth()->user()?->hasPermission('purchases.manage'), 403);
        $this->validate(['supName' => ['required', 'string', 'max:160']]);
        $sup = Supplier::create([
            'name' => $this->supName,
            'phone' => $this->supPhone ?: null,
            'email' => $this->supEmail ?: null,
            'address' => $this->supAddress ?: null,
            'is_active' => true,
        ]);
        $this->purSupplierId = $sup->id;
        $this->reset(['supName', 'supPhone', 'supEmail', 'supAddress']);
        session()->flash('msg', 'Supplier added.');
    }

    public function deleteSupplier(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('purchases.manage'), 403);
        Supplier::whereKey($id)->delete();
    }

    public function createPurchase(): void
    {
        abort_unless(auth()->user()?->hasPermission('purchases.manage'), 403);
        $this->validate([
            'purSupplierId' => ['required', 'exists:suppliers,id'],
            'purProductId' => ['required', 'exists:products,id'],
            'purQty' => ['required', 'integer', 'min:1'],
            'purUnitCost' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function (): void {
            $product = Product::lockForUpdate()->findOrFail($this->purProductId);
            $lineTotal = $this->purQty * $this->purUnitCost;
            $invoice = 'PO-'.random_int(10000, 99999);

            $purchase = Purchase::create([
                'invoice_number' => $invoice,
                'supplier_id' => $this->purSupplierId,
                'purchase_date' => now()->toDateString(),
                'total_amount' => $lineTotal,
                'paid_amount' => $this->purPaidAmount,
                'status' => 'received',
                'notes' => $this->purNotes ?: null,
                'created_by' => auth()->id(),
            ]);

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product->id,
                'quantity' => $this->purQty,
                'unit_cost' => $this->purUnitCost,
                'line_total' => $lineTotal,
            ]);

            $newStock = (int) $product->stock_quantity + $this->purQty;
            $product->update(['stock_quantity' => $newStock, 'cost_price' => (int) round($this->purUnitCost)]);

            InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $this->purQty,
                'balance_after' => $newStock,
                'reference' => $invoice,
                'note' => 'Purchase stock received',
                'created_by' => auth()->id(),
            ]);
        });

        $this->reset(['purNotes', 'purUnitCost', 'purPaidAmount']);
        $this->purQty = 10;
        $this->tab = 'list';
        session()->flash('msg', 'Purchase invoice saved and stock updated transactionally.');
    }

    public function adjustStock(): void
    {
        abort_unless(auth()->user()?->hasPermission('purchases.manage'), 403);
        $this->validate([
            'adjProductId' => ['required', 'exists:products,id'],
            'adjType' => ['required', 'in:in,out,adjustment'],
            'adjQty' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function (): void {
            $product = Product::lockForUpdate()->findOrFail($this->adjProductId);
            $delta = $this->adjType === 'out' ? -$this->adjQty : $this->adjQty;
            $newStock = max(0, (int) $product->stock_quantity + $delta);
            $product->update(['stock_quantity' => $newStock]);

            InventoryMovement::create([
                'product_id' => $product->id,
                'type' => $this->adjType,
                'quantity' => $delta,
                'balance_after' => $newStock,
                'reference' => 'MANUAL-ADJ',
                'note' => $this->adjNote ?: 'Manual stock adjustment',
                'created_by' => auth()->id(),
            ]);
        });

        $this->reset('adjNote');
        $this->adjQty = 1;
        session()->flash('msg', 'Stock movement recorded.');
    }

    public function render()
    {
        return view('livewire.admin.purchases-manager', [
            'purchases' => Purchase::with(['supplier:id,name', 'items.product:id,name_en'])->latest()->get(),
            'suppliers' => Supplier::latest()->get(),
            'products' => Product::orderBy('name_en')->get(['id', 'name_en', 'name_bn', 'stock_quantity']),
            'movements' => InventoryMovement::with('product:id,name_en')->latest()->limit(25)->get(),
        ]);
    }
}
