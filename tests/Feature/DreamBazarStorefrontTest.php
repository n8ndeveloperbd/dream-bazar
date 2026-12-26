<?php

namespace Tests\Feature;

use App\Livewire\CartDrawer;
use App\Livewire\OrderTracker;
use App\Livewire\ProductCatalog;
use App\Livewire\QuickOrderModal;
use Database\Seeders\DemoOrdersSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DreamBazarStorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoStoreSeeder::class);
        $this->seed(DemoOrdersSeeder::class);
    }
    public function test_all_storefront_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/products',
            '/products?category=electronics',
            '/products?collection=special',
            '/product/aura-anc-wireless-earbuds-pro',
            '/wishlist',
            '/orders',
            '/track-order',
            '/login',
            '/register',
            '/forgot-password',
            '/about',
            '/contact',
            '/return-policy',
            '/privacy-policy',
            '/terms',
            '/delivery-info',
            '/hosting-check',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_homepage_contains_bengali_announcement_and_all_collections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('সারা দেশে ক্যাশ অন ডেলিভারি সুবিধা')
            ->assertSee('ট্রেন্ডিং প্রোডাক্ট')
            ->assertSee('ভাইরাল প্রোডাক্ট')
            ->assertSee('নতুন কালেকশন')
            ->assertSee('জনপ্রিয় পণ্য')
            ->assertSee('বিশেষ অফার')
            ->assertSee('Dream')
            ->assertSee('Bazar');
    }

    public function test_language_switcher_toggles_locale(): void
    {
        $this->get('/lang/en')->assertRedirect();
        $this->get('/')
            ->assertOk()
            ->assertSee('Cash on Delivery available nationwide across Bangladesh')
            ->assertSee('Trending Products');

        $this->get('/lang/bn')->assertRedirect();
        $this->get('/')->assertSee('সারা দেশে ক্যাশ অন ডেলিভারি সুবিধা');
    }

    public function test_wishlist_toggle_updates_session(): void
    {
        $this->postJson('/wishlist/toggle', ['product_id' => 1])
            ->assertOk()
            ->assertJson(['added' => true, 'count' => 1]);

        $this->postJson('/wishlist/toggle', ['product_id' => 1])
            ->assertOk()
            ->assertJson(['added' => false, 'count' => 0]);
    }

    public function test_cart_drawer_add_increment_remove_flow(): void
    {
        app()->setLocale('bn');

        Livewire::test(CartDrawer::class)
            ->call('addToCart', 1, 2, true)
            ->assertSet('open', true)
            ->assertSee('অরা প্রো অ্যাক্টিভ নয়েজ ক্যান্সেলিং ইয়ারবাডস')
            ->assertSee('৳2,980')
            ->call('increment', 1)
            ->assertSee('৳4,470')
            ->call('remove', 1)
            ->assertSet('items', []);
    }

    public function test_quick_order_modal_validates_and_confirms_order_with_delivery_zone(): void
    {
        Livewire::test(QuickOrderModal::class)
            ->call('openForProduct', 1, 2)
            ->assertSet('open', true)
            ->set('customerName', '')
            ->set('customerPhone', '12345')
            ->set('deliveryAddress', '')
            ->call('confirmOrder')
            ->assertHasErrors(['customerName', 'customerPhone', 'deliveryAddress'])
            ->set('customerName', 'তানভীর আহমেদ')
            ->set('customerPhone', '01712345678')
            ->set('deliveryAddress', 'ধানমন্ডি রোড ৭, ঢাকা-১২০৫')
            ->set('deliveryZone', 'outside_dhaka')
            ->call('confirmOrder')
            ->assertHasNoErrors()
            ->assertSet('confirmedOrder.total', (1490 * 2) + 120);
    }

    public function test_product_catalog_filters_and_sorts(): void
    {
        Livewire::test(ProductCatalog::class)
            ->set('category', 'electronics')
            ->assertSee('Aura Pro')
            ->set('inStockOnly', true)
            ->set('sort', 'price_asc')
            ->call('clearFilters')
            ->assertSet('category', '')
            ->assertSet('inStockOnly', false);
    }

    public function test_order_tracker_finds_demo_order(): void
    {
        Livewire::test(OrderTracker::class)
            ->set('orderId', 'DB-10482')
            ->set('phone', '01711223344')
            ->call('track')
            ->assertHasNoErrors()
            ->assertSee('রাশেদ করিম')
            ->assertSee('ST-88412');
    }
}
