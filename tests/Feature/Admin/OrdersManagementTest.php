<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\OrdersManager;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Database\Seeders\DemoOrdersSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrdersManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminRbacSeeder::class);
        $this->seed(DemoStoreSeeder::class);
        $this->seed(DemoOrdersSeeder::class);
    }

    public function test_super_admin_can_view_orders_and_print_invoice(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($admin)
            ->get(route('admin.orders.invoice', $order->id))
            ->assertOk()
            ->assertSee('INVOICE')
            ->assertSee($order->order_number);
    }

    public function test_valid_status_transition_records_history_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
        $order = Order::where('status', 'pending')->where('is_incomplete', false)->firstOrFail();

        Livewire::actingAs($admin)
            ->test(OrdersManager::class)
            ->call('openOrder', $order->id)
            ->set('newStatus', 'confirmed')
            ->set('statusNote', 'Customer confirmed by phone')
            ->call('changeOrderStatus')
            ->assertHasNoErrors();

        $this->assertSame('confirmed', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'order.status_changed',
            'auditable_id' => $order->id,
        ]);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
        $order = Order::where('status', 'pending')->where('is_incomplete', false)->firstOrFail();

        Livewire::actingAs($admin)
            ->test(OrdersManager::class)
            ->call('openOrder', $order->id)
            ->set('newStatus', 'delivered')
            ->call('changeOrderStatus')
            ->assertHasErrors('newStatus');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_create_phone_order_persists_with_calculated_totals(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
        $product = Product::firstOrFail();

        Livewire::actingAs($admin)
            ->test(OrdersManager::class)
            ->call('openCreateModal')
            ->set('createName', 'সাদমান সাকিব')
            ->set('createPhone', '01788990011')
            ->set('createAddress', 'ধানমন্ডি ১৫, ঢাকা')
            ->set('createZone', 'outside_dhaka')
            ->set('createSource', 'phone')
            ->set('createProductId', $product->id)
            ->set('createQty', 2)
            ->call('createPhoneOrder')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'customer_phone' => '01788990011',
            'order_source' => 'phone',
            'subtotal' => (int) $product->price * 2,
            'delivery_charge' => 120,
            'total' => ((int) $product->price * 2) + 120,
        ]);
    }

    public function test_order_manager_cannot_edit_order_details_without_permission(): void
    {
        $orderMgr = User::where('email', 'orders@dreambazar.com.bd')->firstOrFail();
        $order = Order::firstOrFail();

        Livewire::actingAs($orderMgr)
            ->test(OrdersManager::class)
            ->call('openOrder', $order->id)
            ->call('saveOrderEdits')
            ->assertForbidden();
    }
}
