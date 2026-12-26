<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminRbacSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'dashboard.view', 'name' => 'View Admin Dashboard', 'group' => 'dashboard'],
            ['slug' => 'orders.view', 'name' => 'View Orders', 'group' => 'orders'],
            ['slug' => 'orders.create', 'name' => 'Create Phone Orders', 'group' => 'orders'],
            ['slug' => 'orders.edit', 'name' => 'Edit Orders', 'group' => 'orders'],
            ['slug' => 'orders.status', 'name' => 'Change Order Status', 'group' => 'orders'],
            ['slug' => 'orders.delete', 'name' => 'Delete Orders', 'group' => 'orders'],
            ['slug' => 'order-guard.manage', 'name' => 'Manage Order Guard', 'group' => 'guard'],
            ['slug' => 'fraud.check', 'name' => 'Use Fraud Checker', 'group' => 'guard'],
            ['slug' => 'purchases.manage', 'name' => 'Manage Purchases & Suppliers', 'group' => 'inventory'],
            ['slug' => 'sales-booster.manage', 'name' => 'Manage Sales Booster', 'group' => 'marketing'],
            ['slug' => 'courier.manage', 'name' => 'Manage Courier Integrations', 'group' => 'courier'],
            ['slug' => 'products.view', 'name' => 'View Products & Categories', 'group' => 'products'],
            ['slug' => 'products.manage', 'name' => 'Create & Edit Products', 'group' => 'products'],
            ['slug' => 'reviews.moderate', 'name' => 'Moderate Product Reviews', 'group' => 'products'],
            ['slug' => 'users.manage', 'name' => 'Manage Admin Users', 'group' => 'users'],
            ['slug' => 'roles.manage', 'name' => 'Manage Roles & Permissions', 'group' => 'users'],
            ['slug' => 'customers.view', 'name' => 'View Customers', 'group' => 'users'],
            ['slug' => 'marketing.manage', 'name' => 'Manage Marketing & Campaigns', 'group' => 'marketing'],
            ['slug' => 'tracking.manage', 'name' => 'Manage Pixel & Tracking', 'group' => 'tracking'],
            ['slug' => 'reports.view', 'name' => 'View Reports & Analytics', 'group' => 'reports'],
            ['slug' => 'accounts.manage', 'name' => 'Manage Income & Expenses', 'group' => 'accounts'],
            ['slug' => 'comms.manage', 'name' => 'Manage SMS & Email', 'group' => 'settings'],
            ['slug' => 'settings.manage', 'name' => 'Manage Store Settings', 'group' => 'settings'],
            ['slug' => 'system.manage', 'name' => 'Manage System & Backups', 'group' => 'system'],
        ];

        $permMap = [];
        foreach ($permissions as $perm) {
            $record = Permission::updateOrCreate(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'group' => $perm['group']]
            );
            $permMap[$perm['slug']] = $record->id;
        }

        $roles = [
            'super-admin' => [
                'name' => 'Super Admin',
                'description' => 'Full unrestricted platform access',
                'is_system' => true,
                'perms' => array_keys($permMap),
            ],
            'admin' => [
                'name' => 'Admin',
                'description' => 'Full store operations except system maintenance',
                'is_system' => true,
                'perms' => array_values(array_diff(array_keys($permMap), ['system.manage'])),
            ],
            'manager' => [
                'name' => 'Manager',
                'description' => 'Daily operations, orders, inventory, and reporting',
                'is_system' => false,
                'perms' => ['dashboard.view', 'orders.view', 'orders.create', 'orders.edit', 'orders.status', 'order-guard.manage', 'fraud.check', 'courier.manage', 'products.view', 'products.manage', 'reviews.moderate', 'customers.view', 'reports.view'],
            ],
            'order-manager' => [
                'name' => 'Order Manager',
                'description' => 'Order processing, fraud checking, and courier booking',
                'is_system' => false,
                'perms' => ['dashboard.view', 'orders.view', 'orders.create', 'orders.status', 'fraud.check', 'courier.manage', 'customers.view'],
            ],
            'inventory-manager' => [
                'name' => 'Inventory Manager',
                'description' => 'Products, stock, purchases, and suppliers',
                'is_system' => false,
                'perms' => ['dashboard.view', 'products.view', 'products.manage', 'purchases.manage'],
            ],
            'accounts-manager' => [
                'name' => 'Accounts Manager',
                'description' => 'Financial transactions, income, expenses, and reports',
                'is_system' => false,
                'perms' => ['dashboard.view', 'orders.view', 'reports.view', 'accounts.manage', 'purchases.manage'],
            ],
            'marketing-manager' => [
                'name' => 'Marketing Manager',
                'description' => 'Coupons, banners, landing pages, sales boosters, and pixels',
                'is_system' => false,
                'perms' => ['dashboard.view', 'products.view', 'sales-booster.manage', 'marketing.manage', 'tracking.manage', 'reports.view'],
            ],
        ];

        $roleMap = [];
        foreach ($roles as $slug => $meta) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                ['name' => $meta['name'], 'description' => $meta['description'], 'is_system' => $meta['is_system']]
            );
            $role->permissions()->sync(array_map(fn (string $p) => $permMap[$p], $meta['perms']));
            $roleMap[$slug] = $role->id;
        }

        // Seeded demo admin accounts for Phase 02 development & testing
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@dreambazar.com.bd'],
            [
                'name' => 'Dream Bazar Super Admin',
                'phone' => '01700000001',
                'password' => Hash::make('DreamAdmin@2026'),
                'is_admin' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->roles()->sync([$roleMap['super-admin']]);

        $orderMgr = User::updateOrCreate(
            ['email' => 'orders@dreambazar.com.bd'],
            [
                'name' => 'Order Manager',
                'phone' => '01700000002',
                'password' => Hash::make('OrderMgr@2026'),
                'is_admin' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $orderMgr->roles()->sync([$roleMap['order-manager']]);
    }
}
