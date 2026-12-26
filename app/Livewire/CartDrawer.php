<?php

namespace App\Livewire;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\PricingService;
use App\Services\StorefrontCatalogService;
use App\Support\StorefrontSession;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    public bool $open = false;

    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    public bool $showCheckoutSummary = false;

    public string $customerName = '';
    public string $customerPhone = '';
    public string $deliveryAddress = '';
    public string $deliveryZone = 'inside_dhaka';
    public string $notes = '';
    public ?array $confirmedOrder = null;

    public function mount(): void
    {
        $this->items = StorefrontSession::cart();
    }

    #[On('add-to-cart')]
    public function addToCart(int $productId, int $qty = 1, bool $openDrawer = false): void
    {
        $product = StorefrontCatalogService::findById($productId);
        if (! $product || ! $product['in_stock']) {
            $this->dispatch('toast', message: app()->getLocale() === 'en' ? 'This product is currently out of stock.' : 'পণ্যটি বর্তমানে স্টকে নেই।', type: 'error');

            return;
        }

        $qty = max(1, min((int) $product['stock'], $qty));
        $cart = StorefrontSession::cart();
        $found = false;

        foreach ($cart as &$item) {
            if ((int) $item['id'] === $productId) {
                $item['qty'] = min((int) $product['stock'], (int) $item['qty'] + $qty);
                $item['price'] = (int) $product['price'];
                $found = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $cart[] = [
                'id' => (int) $product['id'],
                'slug' => $product['slug'],
                'sku' => $product['sku'],
                'name_bn' => $product['name_bn'],
                'name_en' => $product['name_en'],
                'price' => (int) $product['price'],
                'old_price' => (int) $product['old_price'],
                'image' => $product['image'],
                'qty' => $qty,
            ];
        }

        session()->put(StorefrontSession::CART_KEY, $cart);
        $this->items = $cart;
        $this->confirmedOrder = null;

        if ($openDrawer) {
            $this->open = true;
        }

        $this->dispatch('cart-updated', count: StorefrontSession::cartCount());
        $this->dispatch('toast', message: app()->getLocale() === 'en' ? 'Added to cart!' : 'কার্টে যোগ করা হয়েছে!', type: 'success');
    }

    #[On('open-cart')]
    public function openDrawer(): void
    {
        $this->items = StorefrontSession::cart();
        $this->open = true;
    }

    public function closeDrawer(): void
    {
        $this->open = false;
        $this->showCheckoutSummary = false;
    }

    public function increment(int $productId): void
    {
        $cart = StorefrontSession::cart();
        foreach ($cart as &$item) {
            if ((int) $item['id'] === $productId) {
                $item['qty'] = min(20, (int) $item['qty'] + 1);
                break;
            }
        }
        unset($item);

        session()->put(StorefrontSession::CART_KEY, $cart);
        $this->items = $cart;
        $this->dispatch('cart-updated', count: StorefrontSession::cartCount());
    }

    public function decrement(int $productId): void
    {
        $cart = StorefrontSession::cart();
        foreach ($cart as $idx => &$item) {
            if ((int) $item['id'] === $productId) {
                if ((int) $item['qty'] <= 1) {
                    unset($cart[$idx]);
                } else {
                    $item['qty'] = (int) $item['qty'] - 1;
                }
                break;
            }
        }
        unset($item);

        $cart = array_values($cart);
        session()->put(StorefrontSession::CART_KEY, $cart);
        $this->items = $cart;
        $this->dispatch('cart-updated', count: StorefrontSession::cartCount());
    }

    public function remove(int $productId): void
    {
        $cart = array_values(array_filter(
            StorefrontSession::cart(),
            fn (array $item) => (int) $item['id'] !== $productId
        ));

        session()->put(StorefrontSession::CART_KEY, $cart);
        $this->items = $cart;
        $this->dispatch('cart-updated', count: StorefrontSession::cartCount());
    }

    public function proceedToCheckout(): void
    {
        if (empty($this->items)) {
            return;
        }
        $this->showCheckoutSummary = true;
        $this->confirmedOrder = null;
    }

    public function backToCart(): void
    {
        $this->showCheckoutSummary = false;
    }

    public function placeCartOrder(): void
    {
        if (empty($this->items)) {
            return;
        }

        $this->validate([
            'customerName' => ['required', 'string', 'min:2', 'max:120'],
            'customerPhone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'deliveryAddress' => ['required', 'string', 'min:8', 'max:400'],
            'deliveryZone' => ['required', 'in:inside_dhaka,around_dhaka,outside_dhaka'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $order = DB::transaction(function (): Order {
            $subtotal = 0;
            $snapshot = [];

            foreach ($this->items as $item) {
                $locked = Product::lockForUpdate()->find((int) $item['id']);
                $qty = max(1, (int) $item['qty']);
                $unitPrice = $locked ? (int) $locked->price : (int) $item['price'];
                $subtotal += $unitPrice * $qty;

                $snapshot[] = [
                    'product_id' => $locked?->id ?? (int) $item['id'],
                    'name_bn' => $locked?->name_bn ?? $item['name_bn'],
                    'name_en' => $locked?->name_en ?? $item['name_en'],
                    'qty' => $qty,
                    'price' => $unitPrice,
                ];

                if ($locked) {
                    $newStock = max(0, (int) $locked->stock_quantity - $qty);
                    $locked->update([
                        'stock_quantity' => $newStock,
                        'sold_count' => (int) $locked->sold_count + $qty,
                    ]);
                    InventoryMovement::create([
                        'product_id' => $locked->id,
                        'type' => 'out',
                        'quantity' => -$qty,
                        'balance_after' => $newStock,
                        'reference' => 'CART-ORDER',
                        'note' => 'Storefront Cart Checkout',
                    ]);
                }
            }

            $charge = PricingService::deliveryCharge($this->deliveryZone, $subtotal);
            $orderNumber = 'DB-'.random_int(40000, 99999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $this->customerName,
                'customer_phone' => $this->customerPhone,
                'delivery_address' => $this->deliveryAddress,
                'delivery_zone' => $this->deliveryZone,
                'delivery_charge' => $charge,
                'subtotal' => $subtotal,
                'total' => $subtotal + $charge,
                'payment_method' => 'cod',
                'order_source' => 'website',
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'is_incomplete' => false,
                'notes' => $this->notes ?: null,
                'items_snapshot' => $snapshot,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'pending',
                'note' => 'Cart order placed from storefront (Test/Demo COD)',
            ]);

            return $order;
        });

        session()->forget(StorefrontSession::CART_KEY);
        $this->items = [];
        $this->confirmedOrder = [
            'order_id' => $order->order_number,
            'phone' => $order->customer_phone,
            'customer_name' => $order->customer_name,
            'total' => $order->total,
        ];
        $this->showCheckoutSummary = false;
        $this->reset(['customerName', 'customerPhone', 'deliveryAddress', 'notes']);
        $this->dispatch('cart-updated', count: 0);
    }

    public function getSubtotalProperty(): int
    {
        return (int) collect($this->items)->sum(fn (array $item) => (int) $item['price'] * (int) $item['qty']);
    }

    public function getDeliveryChargeProperty(): int
    {
        return PricingService::deliveryCharge($this->deliveryZone, $this->subtotal);
    }

    public function render()
    {
        return view('livewire.cart-drawer', [
            'zones' => PricingService::deliveryZones(),
            'totalCount' => (int) collect($this->items)->sum('qty'),
        ]);
    }
}
