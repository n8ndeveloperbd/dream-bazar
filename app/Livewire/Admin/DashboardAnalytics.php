<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Support\OrderLifecycle;
use Illuminate\Support\Carbon;
use Livewire\Component;

class DashboardAnalytics extends Component
{
    public string $preset = 'this_month';
    public string $startDate = '';
    public string $endDate = '';

    public function mount(): void
    {
        $this->applyPreset('this_month');
    }

    public function applyPreset(string $preset): void
    {
        $this->preset = $preset;
        $now = now();

        match ($preset) {
            'today' => [$this->startDate, $this->endDate] = [$now->toDateString(), $now->toDateString()],
            '7_days' => [$this->startDate, $this->endDate] = [$now->copy()->subDays(6)->toDateString(), $now->toDateString()],
            '30_days' => [$this->startDate, $this->endDate] = [$now->copy()->subDays(29)->toDateString(), $now->toDateString()],
            'this_month' => [$this->startDate, $this->endDate] = [$now->copy()->startOfMonth()->toDateString(), $now->toDateString()],
            'last_month' => [$this->startDate, $this->endDate] = [$now->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(), $now->copy()->subMonthNoOverflow()->endOfMonth()->toDateString()],
            'all_time' => [$this->startDate, $this->endDate] = ['', ''],
            default => null,
        };
    }

    public function applyCustomRange(): void
    {
        $this->preset = 'custom';
    }

    public function render()
    {
        $query = Order::query()->where('is_incomplete', false);

        if ($this->startDate !== '' && $this->endDate !== '') {
            $start = Carbon::parse($this->startDate)->startOfDay();
            $end = Carbon::parse($this->endDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }

        $orders = $query->orderBy('created_at')->get();

        // Real DB counts for secondary KPI cards
        $incompleteQuery = Order::query()->where('is_incomplete', true);
        if ($this->startDate !== '' && $this->endDate !== '') {
            $incompleteQuery->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay(),
            ]);
        }
        $incompleteOrdersCount = $incompleteQuery->count();

        $paymentsToVerifyCount = $orders->where('payment_status', 'pending_verification')->count();
        $reviewsPendingCount = Review::query()->where('status', 'pending')->count();

        $totalOrders = $orders->count();
        $deliveredOrders = $orders->where('status', 'delivered');
        $courierOrders = $orders->where('status', 'with_courier');
        $pendingOrders = $orders->where('status', 'pending');
        $confirmedOrders = $orders->where('status', 'confirmed');
        $processingOrders = $orders->where('status', 'processing');
        $cancelledOrders = $orders->where('status', 'cancelled');
        $returnedOrders = $orders->where('status', 'returned');

        $nonCancelledOrders = $orders->whereNotIn('status', ['cancelled', 'returned']);
        $totalOrderValue = (int) $nonCancelledOrders->sum('total');
        $deliveredValue = (int) $deliveredOrders->sum('total');
        $deliveredProductsValue = (int) $deliveredOrders->sum('subtotal');
        $deliveredDeliveryValue = (int) $deliveredOrders->sum('delivery_charge');
        $codDueCourier = (int) $courierOrders->sum('total');
        $cancelledValue = (int) $cancelledOrders->sum('total');
        $returnedValue = (int) $returnedOrders->sum('total');

        $deliveredCount = $deliveredOrders->count();
        $returnedCount = $returnedOrders->count();
        $cancelledCount = $cancelledOrders->count();
        $courierDenominator = $deliveredCount + $returnedCount;

        $deliverySuccessRate = $courierDenominator > 0
            ? (int) round(($deliveredCount / $courierDenominator) * 100)
            : null;
        $returnRate = $totalOrders > 0 ? (int) round(($returnedCount / $totalOrders) * 100) : 0;
        $cancelRate = $totalOrders > 0 ? (int) round(($cancelledCount / $totalOrders) * 100) : 0;

        // Daily chart buckets from real DB orders
        $daily = $orders->groupBy(fn (Order $o) => $o->created_at?->format('M d') ?? 'N/A')
            ->map(fn ($group, $label) => [
                'label' => $label,
                'count' => $group->count(),
                'value' => (int) $group->sum('total'),
            ])
            ->values();
        $maxDailyCount = max(1, (int) $daily->max('count'));

        // Area-wise sales (count + BDT value)
        $areaBreakdown = [];
        foreach (['inside_dhaka', 'around_dhaka', 'outside_dhaka'] as $zoneKey) {
            $subset = $nonCancelledOrders->where('delivery_zone', $zoneKey);
            $areaBreakdown[$zoneKey] = [
                'count' => $subset->count(),
                'value' => (int) $subset->sum('total'),
            ];
        }

        // Order source analytics from real DB orders
        $sourceBreakdown = [];
        foreach (OrderLifecycle::sources() as $key => $label) {
            $subset = $orders->where('order_source', $key);
            if ($subset->isNotEmpty()) {
                $sourceBreakdown[] = [
                    'key' => $key,
                    'label' => $label,
                    'count' => $subset->count(),
                    'value' => (int) $subset->sum('total'),
                ];
            }
        }
        usort($sourceBreakdown, fn (array $a, array $b) => $b['count'] <=> $a['count']);

        // Best-selling products from DB
        $topProducts = Product::query()
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get(['id', 'name_bn', 'name_en', 'price', 'sold_count', 'stock_quantity', 'primary_image']);

        // Setup alerts (safe under config:cache)
        $setupAlerts = [];
        if (empty(config('dreambazar.integrations.fb_pixel_id')) || empty(config('dreambazar.integrations.fb_capi_token'))) {
            $setupAlerts[] = [
                'label_en' => 'Add Facebook Pixel ID and Conversions API token',
                'label_bn' => 'Facebook Pixel ID এবং Conversions API টোকেন যুক্ত করুন',
                'url' => route('admin.tracking.index'),
            ];
        }
        if (empty(config('dreambazar.integrations.steadfast_api_key'))) {
            $setupAlerts[] = [
                'label_en' => 'Add Steadfast courier API keys (optional)',
                'label_bn' => 'Steadfast কুরিয়ার API কী যুক্ত করুন (ঐচ্ছিক)',
                'url' => route('admin.couriers.index'),
            ];
        }

        return view('livewire.admin.dashboard-analytics', [
            'metrics' => [
                'total_orders' => $totalOrders,
                'total_order_value' => $totalOrderValue,
                'delivered_count' => $deliveredCount,
                'delivered_value' => $deliveredValue,
                'delivered_products_value' => $deliveredProductsValue,
                'delivered_delivery_value' => $deliveredDeliveryValue,
                'courier_count' => $courierOrders->count(),
                'cod_due_courier' => $codDueCourier,
                'to_confirm_count' => $pendingOrders->count(),
                'confirmed_packing_count' => $confirmedOrders->count() + $processingOrders->count(),
                'cancelled_count' => $cancelledCount,
                'cancelled_value' => $cancelledValue,
                'returned_count' => $returnedCount,
                'returned_value' => $returnedValue,
                'delivery_success_rate' => $deliverySuccessRate,
                'return_rate' => $returnRate,
                'cancel_rate' => $cancelRate,
                'incomplete_orders' => $incompleteOrdersCount,
                'payments_to_verify' => $paymentsToVerifyCount,
                'reviews_pending' => $reviewsPendingCount,
            ],
            'daily' => $daily,
            'maxDailyCount' => $maxDailyCount,
            'areaBreakdown' => $areaBreakdown,
            'sourceBreakdown' => $sourceBreakdown,
            'topProducts' => $topProducts,
            'setupAlerts' => $setupAlerts,
            'courierConfigured' => ! empty(config('dreambazar.integrations.steadfast_api_key')),
        ]);
    }
}
