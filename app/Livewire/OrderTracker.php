<?php

namespace App\Livewire;

use App\Models\Order;
use App\Support\StorefrontSession;
use Livewire\Component;

class OrderTracker extends Component
{
    public string $orderId = '';
    public string $phone = '';
    public ?array $order = null;
    public bool $searched = false;

    public function mount(): void
    {
        if (request()->filled('order_id')) {
            $this->orderId = (string) request()->query('order_id');
        }
        if (request()->filled('phone')) {
            $this->phone = (string) request()->query('phone');
        }
        if ($this->orderId !== '' && $this->phone !== '') {
            $this->track();
        }
    }

    public function fillDemo(string $orderId, string $phone): void
    {
        $this->orderId = $orderId;
        $this->phone = $phone;
        $this->track();
    }

    public function track(): void
    {
        $this->validate([
            'orderId' => ['required', 'string', 'min:4', 'max:40'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
        ], [
            'orderId.required' => app()->getLocale() === 'en' ? 'Enter your Order ID.' : 'আপনার অর্ডার আইডি লিখুন।',
            'phone.required' => app()->getLocale() === 'en' ? 'Enter your phone number.' : 'আপনার মোবাইল নম্বর লিখুন।',
        ]);

        $this->searched = true;
        $needleId = strtoupper(trim($this->orderId));
        $needlePhone = preg_replace('/\D+/', '', $this->phone) ?? '';

        $dbOrder = Order::query()->whereRaw('UPPER(order_number) = ?', [$needleId])->first();
        if ($dbOrder) {
            $storedPhone = preg_replace('/\D+/', '', (string) $dbOrder->customer_phone) ?? '';
            if ($storedPhone === $needlePhone || str_ends_with($storedPhone, $needlePhone)) {
                $this->order = [
                    'order_id' => $dbOrder->order_number,
                    'phone' => $dbOrder->customer_phone,
                    'customer_name' => $dbOrder->customer_name,
                    'address' => $dbOrder->delivery_address,
                    'delivery_charge' => $dbOrder->delivery_charge,
                    'total' => $dbOrder->total,
                    'status' => $dbOrder->status,
                    'created_at' => $dbOrder->created_at?->format('d M Y, h:i A') ?? '',
                    'eta' => '2–4 business days',
                    'courier' => $dbOrder->courier_name ? $dbOrder->courier_name.($dbOrder->tracking_code ? " ({$dbOrder->tracking_code})" : '') : 'Pending courier assignment',
                    'items' => $dbOrder->items_snapshot ?? [],
                ];

                return;
            }
        }

        // Fallback for session-only demo orders
        $this->order = collect(StorefrontSession::allOrders())->first(function (array $order) use ($needleId, $needlePhone) {
            $storedPhone = preg_replace('/\D+/', '', (string) $order['phone']) ?? '';

            return strtoupper((string) $order['order_id']) === $needleId
                && ($storedPhone === $needlePhone || str_ends_with($storedPhone, $needlePhone));
        });
    }

    public function render()
    {
        $steps = [
            ['key' => 'pending', 'label_bn' => 'অর্ডার পেন্ডিং', 'label_en' => 'Pending', 'icon' => 'clock'],
            ['key' => 'confirmed', 'label_bn' => 'কনফার্মড', 'label_en' => 'Confirmed', 'icon' => 'check-circle-2'],
            ['key' => 'processing', 'label_bn' => 'প্রসেসিং', 'label_en' => 'Processing', 'icon' => 'package'],
            ['key' => 'with_courier', 'label_bn' => 'কুরিয়ারে হস্তান্তর', 'label_en' => 'With Courier', 'icon' => 'truck'],
            ['key' => 'delivered', 'label_bn' => 'ডেলিভারড', 'label_en' => 'Delivered', 'icon' => 'home'],
        ];

        $statusIndex = -1;
        if ($this->order) {
            foreach ($steps as $i => $step) {
                if ($step['key'] === $this->order['status']) {
                    $statusIndex = $i;
                    break;
                }
            }
        }

        $demoOrders = Order::query()
            ->where('is_incomplete', false)
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (Order $o) => ['order_id' => $o->order_number, 'phone' => $o->customer_phone])
            ->all();

        return view('livewire.order-tracker', [
            'steps' => $steps,
            'statusIndex' => $statusIndex,
            'demoOrders' => $demoOrders,
        ]);
    }
}
