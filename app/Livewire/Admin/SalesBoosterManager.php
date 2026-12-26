<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\SalesBooster;
use Livewire\Attributes\Url;
use Livewire\Component;

class SalesBoosterManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'order-bump';

    public string $title = '';
    public ?int $productId = null;
    public ?int $offerPrice = null;
    public ?int $minOrderAmount = null;
    public ?string $startsAt = null;
    public ?string $endsAt = null;

    public function mount(string $initialTab = 'order-bump'): void
    {
        $this->tab = request()->query('tab', $initialTab);
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->hasPermission('sales-booster.manage'), 403);
        $this->validate(['title' => ['required', 'string', 'max:160']]);

        $type = match ($this->tab) {
            'combo-offer' => 'combo_offer',
            'free-delivery' => 'free_delivery',
            default => 'order_bump',
        };

        SalesBooster::create([
            'type' => $type,
            'title' => $this->title,
            'product_id' => $this->productId ?: null,
            'offer_price' => $this->offerPrice ?: null,
            'min_order_amount' => $this->minOrderAmount ?: null,
            'starts_at' => $this->startsAt ?: null,
            'ends_at' => $this->endsAt ?: null,
            'is_active' => true,
        ]);

        $this->reset(['title', 'productId', 'offerPrice', 'minOrderAmount', 'startsAt', 'endsAt']);
        session()->flash('msg', 'Sales Booster offer created.');
    }

    public function toggle(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('sales-booster.manage'), 403);
        $item = SalesBooster::findOrFail($id);
        $item->update(['is_active' => ! $item->is_active]);
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('sales-booster.manage'), 403);
        SalesBooster::whereKey($id)->delete();
    }

    public function render()
    {
        $type = match ($this->tab) {
            'combo-offer' => 'combo_offer',
            'free-delivery' => 'free_delivery',
            default => 'order_bump',
        };

        return view('livewire.admin.sales-booster-manager', [
            'boosters' => SalesBooster::with('product:id,name_en,price')->where('type', $type)->latest()->get(),
            'products' => Product::orderBy('name_en')->get(['id', 'name_en', 'price']),
        ]);
    }
}
