<?php

namespace App\Livewire;

use App\Models\Coupon;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\PricingService;
use App\Services\StorefrontCatalogService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickOrderModal extends Component
{
    public bool $open = false;

    /** @var array<string, mixed>|null */
    public ?array $product = null;

    public int $qty = 1;
    public string $customerName = '';
    public string $customerPhone = '';
    public string $deliveryAddress = '';
    public string $deliveryZone = 'inside_dhaka';
    public string $notes = '';
    public string $couponCode = '';
    public int $couponDiscount = 0;
    public string $couponFeedback = '';
    public bool $couponValid = false;
    public ?array $confirmedOrder = null;

    #[On('open-quick-order')]
    public function openForProduct(int $productId, int $qty = 1): void
    {
        $product = StorefrontCatalogService::findById($productId);
        if (! $product) {
            return;
        }

        if (! $product['in_stock']) {
            $this->dispatch('toast', message: app()->getLocale() === 'en' ? 'This product is currently out of stock.' : 'পণ্যটি বর্তমানে স্টকে নেই।', type: 'error');

            return;
        }

        $this->resetValidation();
        $this->product = $product;
        $this->qty = max(1, min((int) $product['stock'], $qty));
        $this->couponCode = '';
        $this->couponDiscount = 0;
        $this->couponFeedback = '';
        $this->couponValid = false;
        $this->confirmedOrder = null;
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
        $this->confirmedOrder = null;
    }

    public function increment(): void
    {
        $max = $this->product ? max(1, min(20, (int) $this->product['stock'])) : 20;
        $this->qty = min($max, $this->qty + 1);
        $this->recalculateCoupon();
    }

    public function decrement(): void
    {
        $this->qty = max(1, $this->qty - 1);
        $this->recalculateCoupon();
    }

    public function applyCoupon(): void
    {
        $this->recalculateCoupon();
    }

    protected function recalculateCoupon(): void
    {
        if (! $this->product || trim($this->couponCode) === '') {
            $this->couponDiscount = 0;
            $this->couponFeedback = '';
            $this->couponValid = false;

            return;
        }

        $result = PricingService::validateCoupon($this->couponCode, (int) $this->product['price'] * $this->qty);
        $this->couponValid = $result['valid'];
        $this->couponDiscount = $result['discount'];
        $this->couponFeedback = $result['message'];
    }

    public function confirmOrder(): void
    {
        if (! $this->product) {
            return;
        }

        $this->validate([
            'customerName' => ['required', 'string', 'min:2', 'max:120'],
            'customerPhone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'deliveryAddress' => ['required', 'string', 'min:8', 'max:400'],
            'deliveryZone' => ['required', 'in:inside_dhaka,around_dhaka,outside_dhaka'],
            'notes' => ['nullable', 'string', 'max:300'],
        ], [
            'customerName.required' => app()->getLocale() === 'en' ? 'Please enter your full name.' : 'আপনার সম্পূর্ণ নাম লিখুন।',
            'customerPhone.required' => app()->getLocale() === 'en' ? 'Please enter your mobile number.' : 'আপনার মোবাইল নম্বর লিখুন।',
            'customerPhone.regex' => app()->getLocale() === 'en' ? 'Enter a valid 11-digit BD mobile number (e.g. 017XXXXXXXX).' : 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 017XXXXXXXX)।',
            'deliveryAddress.required' => app()->getLocale() === 'en' ? 'Please enter your full delivery address.' : 'আপনার সম্পূর্ণ ডেলিভারি ঠিকানা লিখুন।',
        ]);

        $order = DB::transaction(function (): ?Order {
            $lockedProduct = Product::lockForUpdate()->whereKey((int) $this->product['id'])->where('is_active', true)->first();
            if (! $lockedProduct || (int) $lockedProduct->stock_quantity < $this->qty) {
                $this->addError('qty', 'Insufficient stock available.');

                return null;
            }

            $discount = 0;
            $couponModel = null;
            if (trim($this->couponCode) !== '') {
                $check = PricingService::validateCoupon($this->couponCode, (int) $lockedProduct->price * $this->qty);
                if ($check['valid']) {
                    $discount = $check['discount'];
                    $couponModel = $check['coupon'];
                }
            }

            $totals = PricingService::calculateTotals((int) $lockedProduct->price, $this->qty, $this->deliveryZone, $discount);
            $orderNumber = 'DB-'.random_int(40000, 99999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $this->customerName,
                'customer_phone' => $this->customerPhone,
                'delivery_address' => $this->deliveryAddress,
                'delivery_zone' => $this->deliveryZone,
                'delivery_charge' => $totals['delivery_charge'],
                'subtotal' => $totals['subtotal'] - $totals['discount'],
                'total' => $totals['total'],
                'payment_method' => 'cod',
                'order_source' => 'website',
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'is_incomplete' => false,
                'notes' => trim(($this->notes !== '' ? $this->notes : '').($couponModel ? " [Coupon: {$couponModel->code} -৳{$discount}]" : '')) ?: null,
                'items_snapshot' => [[
                    'product_id' => $lockedProduct->id,
                    'name_bn' => $lockedProduct->name_bn,
                    'name_en' => $lockedProduct->name_en,
                    'qty' => $this->qty,
                    'price' => (int) $lockedProduct->price,
                ]],
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'pending',
                'note' => 'Quick Order placed from storefront (Test/Demo COD)',
            ]);

            $newStock = max(0, (int) $lockedProduct->stock_quantity - $this->qty);
            $lockedProduct->update([
                'stock_quantity' => $newStock,
                'sold_count' => (int) $lockedProduct->sold_count + $this->qty,
            ]);

            InventoryMovement::create([
                'product_id' => $lockedProduct->id,
                'type' => 'out',
                'quantity' => -$this->qty,
                'balance_after' => $newStock,
                'reference' => $orderNumber,
                'note' => 'Storefront Quick Order',
            ]);

            if ($couponModel instanceof Coupon) {
                $couponModel->increment('used_count');
            }

            return $order;
        });

        if (! $order) {
            return;
        }

        $zones = PricingService::deliveryZones();
        $zone = $zones[$this->deliveryZone] ?? reset($zones);

        $this->confirmedOrder = [
            'order_id' => $order->order_number,
            'phone' => $order->customer_phone,
            'customer_name' => $order->customer_name,
            'eta' => app()->getLocale() === 'en' ? ($zone['eta_en'] ?? '2-4 days') : ($zone['eta_bn'] ?? '২–৪ কার্যদিবস'),
            'total' => $order->total,
        ];

        $this->reset(['customerName', 'customerPhone', 'deliveryAddress', 'notes', 'couponCode', 'couponDiscount', 'couponFeedback', 'couponValid']);
        $this->dispatch('toast', message: app()->getLocale() === 'en' ? 'Order confirmed! (Demo COD)' : 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!', type: 'success');
    }

    public function getSubtotalProperty(): int
    {
        return $this->product ? (int) $this->product['price'] * $this->qty : 0;
    }

    public function getDeliveryChargeProperty(): int
    {
        return PricingService::deliveryCharge($this->deliveryZone, max(0, $this->subtotal - $this->couponDiscount));
    }

    public function getGrandTotalProperty(): int
    {
        return max(0, $this->subtotal - $this->couponDiscount) + $this->deliveryCharge;
    }

    public function render()
    {
        return view('livewire.quick-order-modal', [
            'zones' => PricingService::deliveryZones(),
        ]);
    }
}
