<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\FraudCheckerManager;
use App\Livewire\Admin\MarketingManager;
use App\Livewire\Admin\OrderGuardManager;
use App\Livewire\Admin\ProductsManager;
use App\Livewire\Admin\PurchasesManager;
use App\Livewire\Admin\ReportsAccountsManager;
use App\Livewire\Admin\SettingsPanelManager;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Database\Seeders\DemoOrdersSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AllAdminModulesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminRbacSeeder::class);
        $this->seed(DemoStoreSeeder::class);
        $this->seed(DemoOrdersSeeder::class);
        $this->admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
    }

    public function test_all_15_menus_and_submenus_render_without_placeholders(): void
    {
        $urls = [
            '/admin',
            '/admin/orders', '/admin/orders/pending', '/admin/orders/incomplete', '/admin/orders/confirmed',
            '/admin/orders/processing', '/admin/orders/with_courier', '/admin/orders/delivered',
            '/admin/orders/payments_to_verify', '/admin/orders/on_hold', '/admin/orders/cancelled', '/admin/orders/returned',
            '/admin/order-guard', '/admin/order-guard/limits', '/admin/order-guard/fraud', '/admin/order-guard/blocks', '/admin/order-guard/auto-call',
            '/admin/fraud-checker', '/admin/fraud-checker/auto-hold', '/admin/fraud-checker/api-setup',
            '/admin/purchases', '/admin/purchases/new', '/admin/purchases/suppliers', '/admin/purchases/stock',
            '/admin/sales-booster', '/admin/sales-booster/combo-offer', '/admin/sales-booster/free-delivery',
            '/admin/couriers', '/admin/couriers/pathao',
            '/admin/products', '/admin/products/add', '/admin/products/categories', '/admin/products/subcategories',
            '/admin/products/child-categories', '/admin/products/brands', '/admin/products/colors', '/admin/products/sizes', '/admin/products/reviews',
            '/admin/users', '/admin/users/roles', '/admin/users/permissions', '/admin/users/customers',
            '/admin/marketing', '/admin/marketing/banners', '/admin/marketing/landing-pages', '/admin/marketing/popup-offers', '/admin/marketing/sms-campaigns',
            '/admin/tracking', '/admin/tracking/tiktok', '/admin/tracking/analytics', '/admin/tracking/other',
            '/admin/reports', '/admin/reports/analytics', '/admin/reports/returns', '/admin/reports/staff', '/admin/reports/pnl', '/admin/reports/expenses',
            '/admin/comms', '/admin/comms/smtp', '/admin/comms/telegram',
            '/admin/settings', '/admin/settings/delivery-charge', '/admin/settings/delivery-zones', '/admin/settings/payment',
            '/admin/settings/orders-stock', '/admin/settings/login-maintenance', '/admin/settings/seo', '/admin/settings/social', '/admin/settings/pages',
            '/admin/system', '/admin/system/logs',
        ];

        foreach ($urls as $url) {
            $res = $this->actingAs($this->admin)->get($url);
            $res->assertOk();
            $res->assertDontSee('ready for full implementation');
            $res->assertDontSee('Coming soon');
            $res->assertDontSee('Under construction');
        }
    }

    public function test_core_admin_crud_and_transactional_stock_workflows(): void
    {
        // Order Guard blocklist CRUD
        Livewire::actingAs($this->admin)
            ->test(OrderGuardManager::class)
            ->set('blockType', 'phone')
            ->set('blockValue', '01799000111')
            ->call('addBlock');
        $this->assertDatabaseHas('blocked_entities', ['type' => 'phone', 'value' => '01799000111']);

        // Fraud Checker internal lookup
        Livewire::actingAs($this->admin)
            ->test(FraudCheckerManager::class)
            ->set('phone', '01711223344')
            ->call('checkNumber')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('fraud_checks', ['phone' => '01711223344']);

        // Supplier + Transactional Purchase stock update
        $product = Product::firstOrFail();
        $initialStock = (int) $product->stock_quantity;
        $supplier = Supplier::create(['name' => 'Dhaka Traders', 'is_active' => true]);

        Livewire::actingAs($this->admin)
            ->test(PurchasesManager::class)
            ->set('purSupplierId', $supplier->id)
            ->set('purProductId', $product->id)
            ->set('purQty', 15)
            ->set('purUnitCost', 900)
            ->call('createPurchase')
            ->assertHasNoErrors();
        $this->assertSame($initialStock + 15, (int) $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'type' => 'in', 'quantity' => 15]);

        // Product Brand/Color/Size CRUD
        Livewire::actingAs($this->admin)
            ->test(ProductsManager::class)
            ->set('brandName', 'DreamTech')
            ->call('saveBrand');
        $this->assertDatabaseHas('brands', ['name' => 'DreamTech']);

        // Coupon CRUD
        Livewire::actingAs($this->admin)
            ->test(MarketingManager::class)
            ->set('couponCode', 'EID20')
            ->set('couponType', 'percent')
            ->set('couponValue', 20)
            ->call('saveCoupon');
        $this->assertDatabaseHas('coupons', ['code' => 'EID20', 'value' => 20]);

        // Financial Transaction CRUD
        Livewire::actingAs($this->admin)
            ->test(ReportsAccountsManager::class)
            ->set('txType', 'expense')
            ->set('txCategory', 'Facebook Ads')
            ->set('txAmount', 4500)
            ->call('addTransaction');
        $this->assertDatabaseHas('financial_transactions', ['category' => 'Facebook Ads', 'amount' => 4500]);

        // Encrypted Settings storage check
        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'tracking', 'initialTab' => 'facebook'])
            ->set('values.fb_pixel_id', '123456789')
            ->set('values.fb_capi_token', 'super-secret-token')
            ->call('save');
        $stored = Setting::where('group', 'tracking_facebook')->where('key', 'fb_capi_token')->firstOrFail();
        $this->assertTrue($stored->is_encrypted);
        $this->assertNotSame('super-secret-token', $stored->value);
    }
}
