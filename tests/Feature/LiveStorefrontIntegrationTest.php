<?php

namespace Tests\Feature;

use App\Livewire\Admin\MarketingManager;
use App\Livewire\Admin\ProductsManager;
use App\Livewire\Admin\SettingsPanelManager;
use App\Livewire\QuickOrderModal;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LiveStorefrontIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminRbacSeeder::class);
        $this->seed(DemoStoreSeeder::class);
        $this->admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
    }

    public function test_admin_creates_product_and_storefront_displays_it(): void
    {
        $cat = Category::firstOrFail();

        Livewire::actingAs($this->admin)
            ->test(ProductsManager::class)
            ->set('prodNameBn', 'নতুন স্মার্ট স্পিকার প্রো')
            ->set('prodNameEn', 'New Smart Speaker Pro')
            ->set('prodSku', 'DB-SPK-999')
            ->set('prodCategoryId', $cat->id)
            ->set('prodPrice', 1990)
            ->set('prodStock', 15)
            ->call('saveProduct')
            ->assertHasNoErrors();

        $this->get('/products?q=DB-SPK-999')
            ->assertOk()
            ->assertSee('নতুন স্মার্ট স্পিকার প্রো')
            ->assertSee('1,990');
    }

    public function test_admin_edits_product_and_storefront_shows_updated_data(): void
    {
        $product = Product::firstOrFail();

        Livewire::actingAs($this->admin)
            ->test(ProductsManager::class)
            ->call('editProduct', $product->id)
            ->set('prodNameEn', 'Updated Flagship Gadget')
            ->set('prodPrice', 2999)
            ->call('saveProduct')
            ->assertHasNoErrors();

        $this->withSession(['locale' => 'en'])
            ->get('/product/'.$product->fresh()->slug)
            ->assertOk()
            ->assertSee('Updated Flagship Gadget')
            ->assertSee('2,999');
    }

    public function test_admin_publishes_banner_and_homepage_displays_it(): void
    {
        Livewire::actingAs($this->admin)
            ->test(MarketingManager::class)
            ->set('bannerTitle', 'বিশেষ উইন্টার ক্যাম্পেইন লাইভ!')
            ->set('bannerSubtitle', 'সারা দেশে দ্রুত ডেলিভারি')
            ->set('bannerImage', 'images/banners/hero-special-offers.webp')
            ->set('bannerUrl', '/products?collection=special')
            ->call('saveBanner')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('বিশেষ উইন্টার ক্যাম্পেইন লাইভ!');
    }

    public function test_admin_changes_stock_and_storefront_reflects_availability(): void
    {
        $product = Product::where('stock_quantity', '>', 0)->firstOrFail();
        $product->update(['stock_quantity' => 0]);

        $this->withSession(['locale' => 'en'])
            ->get('/product/'.$product->slug)
            ->assertOk()
            ->assertSee('Out of Stock');
    }

    public function test_admin_creates_coupon_and_checkout_validates_it(): void
    {
        Livewire::actingAs($this->admin)
            ->test(MarketingManager::class)
            ->set('couponCode', 'LIVE10')
            ->set('couponType', 'percent')
            ->set('couponValue', 10)
            ->call('saveCoupon')
            ->assertHasNoErrors();

        $product = Product::where('stock_quantity', '>', 2)->firstOrFail();
        $expectedDiscount = (int) round(((int) $product->price * 10) / 100);
        $expectedTotal = ((int) $product->price - $expectedDiscount) + 60;

        Livewire::test(QuickOrderModal::class)
            ->call('openForProduct', $product->id, 1)
            ->set('couponCode', 'LIVE10')
            ->call('applyCoupon')
            ->assertSet('couponValid', true)
            ->assertSet('couponDiscount', $expectedDiscount)
            ->set('customerName', 'কামাল হোসেন')
            ->set('customerPhone', '01712345678')
            ->set('deliveryAddress', 'ধানমন্ডি রোড ৭, ঢাকা-১২০৫')
            ->set('deliveryZone', 'inside_dhaka')
            ->call('confirmOrder')
            ->assertHasNoErrors()
            ->assertSet('confirmedOrder.total', $expectedTotal);
    }

    public function test_admin_changes_delivery_fee_and_checkout_recalculates_total(): void
    {
        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'settings', 'initialTab' => 'delivery-charge'])
            ->set('values.charge_inside_dhaka', '85')
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('stock_quantity', '>', 1)->firstOrFail();

        Livewire::test(QuickOrderModal::class)
            ->call('openForProduct', $product->id, 1)
            ->set('deliveryZone', 'inside_dhaka')
            ->assertSet('deliveryCharge', 85)
            ->assertSet('grandTotal', (int) $product->price + 85);
    }

    public function test_admin_disables_product_and_storefront_hides_it(): void
    {
        $product = Product::firstOrFail();
        $slug = $product->slug;
        $product->update(['is_active' => false]);

        $this->get('/product/'.$slug)->assertNotFound();
    }
}
