<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\DashboardAnalytics;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Database\Seeders\DemoOrdersSeeder;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminRbacSeeder::class);
        $this->seed(DemoStoreSeeder::class);
        $this->seed(DemoOrdersSeeder::class);
    }

    public function test_dashboard_displays_live_order_status_and_accounts_sections(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('অর্ডার স্ট্যাটাস')
            ->assertSee('পারফরম্যান্স')
            ->assertSee('অ্যাকাউন্টস')
            ->assertSee('কুরিয়ার অটো-চেক')
            ->assertSee('সর্বাধিক বিক্রিত পণ্য')
            ->assertSee('দৈনিক অর্ডার চার্ট')
            ->assertSee('এলাকাভিত্তিক বিক্রি')
            ->assertSee('অর্ডারের উৎস');

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Order Status')
            ->assertSee('Performance')
            ->assertSee('Accounts')
            ->assertSee('Courier auto-check')
            ->assertSee('Best-selling Products')
            ->assertSee('Daily Order Chart')
            ->assertSee('Area-wise Sales')
            ->assertSee('Order Sources');
    }

    public function test_dashboard_date_preset_filters_update_metrics(): void
    {
        Livewire::test(DashboardAnalytics::class)
            ->call('applyPreset', 'all_time')
            ->assertViewHas('metrics', fn (array $m) => $m['total_orders'] === 12
                && $m['delivered_count'] === 3
                && $m['courier_count'] === 2
                && $m['to_confirm_count'] === 3
                && $m['cancelled_count'] === 1
                && $m['returned_count'] === 1
                && $m['delivery_success_rate'] === 75
                && $m['incomplete_orders'] === 2
                && $m['payments_to_verify'] === 1
                && $m['reviews_pending'] === 1)
            ->call('applyPreset', 'today')
            ->assertViewHas('metrics', fn (array $m) => $m['total_orders'] === 2);
    }
}
