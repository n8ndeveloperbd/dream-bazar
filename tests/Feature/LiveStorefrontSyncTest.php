<?php

namespace Tests\Feature;

use App\Livewire\Admin\HomepageSectionsManager;
use App\Livewire\Admin\SettingsPanelManager;
use App\Models\HomepageSection;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LiveStorefrontSyncTest extends TestCase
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

    public function test_branding_logo_colors_and_announcement_sync_live(): void
    {
        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'settings', 'initialTab' => 'branding'])
            ->set('values.logo_url', 'images/custom-logo.png')
            ->set('values.color_primary', '#0f5132')
            ->set('values.announcement_bn', 'বিশেষ ঈদ ফ্রি ডেলিভারি চলছে!')
            ->set('values.announcement_visible', '1')
            ->call('save');

        $this->get('/')
            ->assertOk()
            ->assertSee('images/custom-logo.png')
            ->assertSee('--color-brand-green: #0f5132')
            ->assertSee('বিশেষ ঈদ ফ্রি ডেলিভারি চলছে!');

        // Hide announcement bar
        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'settings', 'initialTab' => 'branding'])
            ->set('values.announcement_visible', '0')
            ->call('save');

        $this->get('/')->assertOk()->assertDontSee('বিশেষ ঈদ ফ্রি ডেলিভারি চলছে!');
    }

    public function test_homepage_sections_reorder_edit_and_admin_preview_isolation(): void
    {
        $this->actingAs($this->admin)->get('/admin/homepage-sections')->assertOk();

        $first = HomepageSection::where('key', 'trending')->firstOrFail();
        $second = HomepageSection::where('key', 'viral')->firstOrFail();

        // Move trending down below viral and edit its title
        Livewire::actingAs($this->admin)
            ->test(HomepageSectionsManager::class)
            ->call('moveDown', $first->id)
            ->call('editSection', $first->id)
            ->set('titleBn', 'আপডেটেড ট্রেন্ডিং কালেকশন')
            ->call('saveSection');

        $html = $this->get('/')->assertOk()->assertSee('আপডেটেড ট্রেন্ডিং কালেকশন')->getContent();
        $this->assertLessThan(strpos($html, 'data-homepage-section="trending"'), strpos($html, 'data-homepage-section="viral"'));

        // Hide section -> hidden for guests, visible ONLY for admin with ?preview=1
        Livewire::actingAs($this->admin)
            ->test(HomepageSectionsManager::class)
            ->call('toggleActive', $second->id);

        auth()->logout();
        $this->get('/')->assertOk()->assertDontSee('data-homepage-section="viral"', false);
        $this->get('/?preview=1')->assertOk()->assertDontSee('data-homepage-section="viral"', false);

        $this->actingAs($this->admin)
            ->get('/?preview=1')
            ->assertOk()
            ->assertSee('data-homepage-section="viral"', false);
    }

    public function test_footer_and_seo_settings_sync_live(): void
    {
        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'settings', 'initialTab' => 'footer'])
            ->set('values.copyright', '© 2027 Dream Bazar Custom Footer')
            ->call('save');

        Livewire::actingAs($this->admin)
            ->test(SettingsPanelManager::class, ['section' => 'settings', 'initialTab' => 'seo'])
            ->set('values.meta_title', 'Dream Bazar Official SEO Title')
            ->set('values.meta_description', 'Official SEO description for Dream Bazar.')
            ->call('save');

        $this->get('/products')
            ->assertOk()
            ->assertSee('© 2027 Dream Bazar Custom Footer')
            ->assertSee('Official SEO description for Dream Bazar.');
    }
}
