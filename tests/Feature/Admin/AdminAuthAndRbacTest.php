<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\AdminRbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminRbacSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_cannot_access_admin_or_login(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('Secret123!'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'customer@example.com',
            'password' => 'Secret123!',
        ])->assertSessionHasErrors('email');

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_inactive_admin_cannot_login(): void
    {
        $admin = User::where('email', 'admin@dreambazar.com.bd')->firstOrFail();
        $admin->update(['is_active' => false]);

        $this->post('/admin/login', [
            'email' => 'admin@dreambazar.com.bd',
            'password' => 'DreamAdmin@2026',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_super_admin_can_login_access_all_modules_and_logout(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@dreambazar.com.bd',
            'password' => 'DreamAdmin@2026',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.login']);

        $this->get('/admin')->assertOk()->assertSee('Dream');
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/system')->assertOk();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_order_manager_has_scoped_permissions_only(): void
    {
        $orderMgr = User::where('email', 'orders@dreambazar.com.bd')->firstOrFail();

        $this->actingAs($orderMgr)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($orderMgr)
            ->get('/admin/orders')
            ->assertOk();

        $this->actingAs($orderMgr)
            ->get('/admin/couriers')
            ->assertOk();

        // Restricted modules must return 403 on backend even if URL is typed directly
        $this->actingAs($orderMgr)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($orderMgr)
            ->get('/admin/settings')
            ->assertForbidden();

        $this->actingAs($orderMgr)
            ->get('/admin/system')
            ->assertForbidden();
    }
}
