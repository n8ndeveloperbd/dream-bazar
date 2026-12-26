<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Support\OrderLifecycle;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OrdersManager extends Component
{
    use WithPagination;

    #[Url(as: 'tab')]
    public string $tab = 'all';

    public string $search = '';
    public string $paymentFilter = '';
    public string $courierFilter = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    /** @var array<int, int> */
    public array $selected = [];
    public string $bulkStatus = '';

    // Order detail / edit modal
    public ?int $activeOrderId = null;
    public string $editCustomerName = '';
    public string $editCustomerPhone = '';
    public string $editAddress = '';
    public string $editZone = 'inside_dhaka';
    public string $editPaymentStatus = 'unpaid';
    public string $editCourierName = '';
    public string $editTrackingCode = '';
    public string $editInternalNotes = '';
    public string $newStatus = '';
    public string $statusNote = '';

    // New Phone Order modal
    public bool $showCreateModal = false;
    public string $createName = '';
    public string $createPhone = '';
    public string $createAddress = '';
    public string $createZone = 'inside_dhaka';
    public string $createSource = 'phone';
    public ?int $createProductId = null;
    public int $createQty = 1;
    public string $createNotes = '';

    public function mount(string $initialTab = 'all'): void
    {
        if (request()->filled('tab')) {
            $this->tab = (string) request()->query('tab');
        } else {
            $this->tab = $initialTab;
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->selected = [];
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'paymentFilter', 'courierFilter', 'dateFrom', 'dateTo', 'selected']);
        $this->tab = 'all';
        $this->resetPage();
    }

    public function openOrder(int $orderId): void
    {
        $order = Order::with('statusHistories.changedBy:id,name')->findOrFail($orderId);
        $this->activeOrderId = $order->id;
        $this->editCustomerName = $order->customer_name;
        $this->editCustomerPhone = $order->customer_phone;
        $this->editAddress = $order->delivery_address;
        $this->editZone = $order->delivery_zone;
        $this->editPaymentStatus = $order->payment_status;
        $this->editCourierName = (string) ($order->courier_name ?? '');
        $this->editTrackingCode = (string) ($order->tracking_code ?? '');
        $this->editInternalNotes = (string) ($order->internal_notes ?? '');
        $this->newStatus = $order->status;
        $this->statusNote = '';
        $this->resetValidation();
    }

    public function closeOrder(): void
    {
        $this->activeOrderId = null;
    }

    public function changeOrderStatus(): void
    {
        abort_unless(auth()->user()?->hasPermission('orders.status'), 403);
        if (! $this->activeOrderId) {
            return;
        }

        $order = Order::findOrFail($this->activeOrderId);

        if (! OrderLifecycle::canTransition($order->status, $this->newStatus)) {
            $this->addError('newStatus', "Invalid status transition from '{$order->status}' to '{$this->newStatus}'.");

            return;
        }

        DB::transaction(function () use ($order): void {
            $from = $order->status;
            $order->update([
                'status' => $this->newStatus,
                'is_incomplete' => false,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => auth()->id(),
                'from_status' => $from,
                'to_status' => $this->newStatus,
                'note' => $this->statusNote !== '' ? $this->statusNote : 'Updated by admin',
            ]);

            AuditLog::record('order.status_changed', $order, ['status' => $from], ['status' => $this->newStatus]);
        });

        $this->statusNote = '';
        session()->flash('orders_message', "Order {$order->order_number} status updated to ".OrderLifecycle::label($this->newStatus, 'en').'.');
    }

    public function saveOrderEdits(): void
    {
        abort_unless(auth()->user()?->hasPermission('orders.edit'), 403);
        if (! $this->activeOrderId) {
            return;
        }

        $this->validate([
            'editCustomerName' => ['required', 'string', 'min:2', 'max:160'],
            'editCustomerPhone' => ['required', 'string', 'min:8', 'max:30'],
            'editAddress' => ['required', 'string', 'min:5', 'max:500'],
            'editZone' => ['required', 'in:inside_dhaka,around_dhaka,outside_dhaka'],
            'editPaymentStatus' => ['required', 'in:unpaid,pending_verification,paid,refunded'],
            'editCourierName' => ['nullable', 'string', 'max:120'],
            'editTrackingCode' => ['nullable', 'string', 'max:120'],
            'editInternalNotes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::findOrFail($this->activeOrderId);
        $charge = (int) config("dreambazar.delivery_zones.{$this->editZone}.charge", $order->delivery_charge);

        $old = $order->only(['customer_name', 'customer_phone', 'delivery_address', 'delivery_zone', 'payment_status', 'courier_name', 'tracking_code']);

        $order->update([
            'customer_name' => $this->editCustomerName,
            'customer_phone' => $this->editCustomerPhone,
            'delivery_address' => $this->editAddress,
            'delivery_zone' => $this->editZone,
            'delivery_charge' => $charge,
            'total' => (int) $order->subtotal + $charge,
            'payment_status' => $this->editPaymentStatus,
            'courier_name' => $this->editCourierName ?: null,
            'tracking_code' => $this->editTrackingCode ?: null,
            'internal_notes' => $this->editInternalNotes ?: null,
        ]);

        AuditLog::record('order.updated', $order, $old, $order->only(array_keys($old)));
        session()->flash('orders_message', "Order {$order->order_number} details saved.");
    }

    public function applyBulkStatus(): void
    {
        abort_unless(auth()->user()?->hasPermission('orders.status'), 403);
        if (empty($this->selected) || $this->bulkStatus === '') {
            return;
        }

        $updated = 0;
        $skipped = 0;

        DB::transaction(function () use (&$updated, &$skipped): void {
            $orders = Order::whereIn('id', $this->selected)->get();
            foreach ($orders as $order) {
                if (! OrderLifecycle::canTransition($order->status, $this->bulkStatus)) {
                    $skipped++;
                    continue;
                }
                if ($order->status === $this->bulkStatus) {
                    continue;
                }
                $from = $order->status;
                $order->update(['status' => $this->bulkStatus, 'is_incomplete' => false]);
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => auth()->id(),
                    'from_status' => $from,
                    'to_status' => $this->bulkStatus,
                    'note' => 'Bulk status update',
                ]);
                $updated++;
            }
        });

        $this->selected = [];
        $this->bulkStatus = '';
        session()->flash('orders_message', "Bulk update complete: {$updated} updated".($skipped > 0 ? ", {$skipped} skipped (invalid transition)." : '.'));
    }

    public function openCreateModal(): void
    {
        abort_unless(auth()->user()?->hasPermission('orders.create'), 403);
        $this->resetValidation();
        $firstProduct = Product::query()->where('is_active', true)->first();
        $this->createProductId = $firstProduct?->id;
        $this->createQty = 1;
        $this->createSource = 'phone';
        $this->createZone = 'inside_dhaka';
        $this->showCreateModal = true;
    }

    public function createPhoneOrder(): void
    {
        abort_unless(auth()->user()?->hasPermission('orders.create'), 403);

        $this->validate([
            'createName' => ['required', 'string', 'min:2', 'max:160'],
            'createPhone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'createAddress' => ['required', 'string', 'min:5', 'max:500'],
            'createZone' => ['required', 'in:inside_dhaka,around_dhaka,outside_dhaka'],
            'createSource' => ['required', 'in:phone,whatsapp,facebook,manual,website'],
            'createProductId' => ['required', 'exists:products,id'],
            'createQty' => ['required', 'integer', 'min:1', 'max:50'],
            'createNotes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function (): Order {
            $product = Product::findOrFail($this->createProductId);
            $charge = (int) config("dreambazar.delivery_zones.{$this->createZone}.charge", 60);
            $subtotal = (int) $product->price * $this->createQty;
            $number = 'DB-'.random_int(30000, 99999);

            $order = Order::create([
                'order_number' => $number,
                'assigned_to' => auth()->id(),
                'customer_name' => $this->createName,
                'customer_phone' => $this->createPhone,
                'delivery_address' => $this->createAddress,
                'delivery_zone' => $this->createZone,
                'delivery_charge' => $charge,
                'subtotal' => $subtotal,
                'total' => $subtotal + $charge,
                'payment_method' => 'cod',
                'order_source' => $this->createSource,
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'is_incomplete' => false,
                'notes' => $this->createNotes ?: null,
                'items_snapshot' => [[
                    'product_id' => $product->id,
                    'name_bn' => $product->name_bn,
                    'name_en' => $product->name_en,
                    'qty' => $this->createQty,
                    'price' => (int) $product->price,
                ]],
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => auth()->id(),
                'from_status' => null,
                'to_status' => 'pending',
                'note' => 'Created manually ('.ucfirst($this->createSource).')',
            ]);

            AuditLog::record('order.created', $order);

            return $order;
        });

        $this->showCreateModal = false;
        $this->reset(['createName', 'createPhone', 'createAddress', 'createNotes']);
        session()->flash('orders_message', "Order {$order->order_number} created successfully.");
    }

    public function render()
    {
        $query = Order::query()->latest();

        match ($this->tab) {
            'incomplete' => $query->where('is_incomplete', true),
            'payments_to_verify' => $query->where('is_incomplete', false)->where('payment_status', 'pending_verification'),
            'all' => $query->where('is_incomplete', false),
            default => $query->where('is_incomplete', false)->where('status', $this->tab),
        };

        if ($this->search !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term)
                    ->orWhere('customer_name', 'like', $term);
            });
        }

        if ($this->paymentFilter !== '') {
            $query->where('payment_status', $this->paymentFilter);
        }

        if ($this->courierFilter !== '') {
            $query->where('courier_name', $this->courierFilter);
        }

        if ($this->dateFrom !== '') {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo !== '') {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $tabCounts = [
            'all' => Order::where('is_incomplete', false)->count(),
            'pending' => Order::where('is_incomplete', false)->where('status', 'pending')->count(),
            'incomplete' => Order::where('is_incomplete', true)->count(),
            'confirmed' => Order::where('is_incomplete', false)->where('status', 'confirmed')->count(),
            'processing' => Order::where('is_incomplete', false)->where('status', 'processing')->count(),
            'with_courier' => Order::where('is_incomplete', false)->where('status', 'with_courier')->count(),
            'delivered' => Order::where('is_incomplete', false)->where('status', 'delivered')->count(),
            'payments_to_verify' => Order::where('is_incomplete', false)->where('payment_status', 'pending_verification')->count(),
            'on_hold' => Order::where('is_incomplete', false)->where('status', 'on_hold')->count(),
            'cancelled' => Order::where('is_incomplete', false)->where('status', 'cancelled')->count(),
            'returned' => Order::where('is_incomplete', false)->where('status', 'returned')->count(),
        ];

        $activeOrder = $this->activeOrderId
            ? Order::with('statusHistories.changedBy:id,name')->find($this->activeOrderId)
            : null;

        return view('livewire.admin.orders-manager', [
            'orders' => $query->paginate(15),
            'tabCounts' => $tabCounts,
            'activeOrder' => $activeOrder,
            'products' => Product::query()->where('is_active', true)->orderBy('name_en')->get(['id', 'name_bn', 'name_en', 'price']),
            'statuses' => OrderLifecycle::statuses(),
            'zones' => config('dreambazar.delivery_zones'),
        ]);
    }
}
