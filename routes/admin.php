<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrdersController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Authentication
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    // Authenticated & Active Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // 01. Dashboard
        Route::get('/', AdminDashboardController::class)
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        // 02. Orders
        Route::get('/orders/{order}/invoice', [AdminOrdersController::class, 'invoice'])
            ->whereNumber('order')
            ->middleware('permission:orders.view')
            ->name('orders.invoice');
        Route::get('/orders/{tab?}', [AdminOrdersController::class, 'index'])
            ->middleware('permission:orders.view')
            ->name('orders.index');

        // 03. Order Guard
        Route::get('/order-guard/{tab?}', fn ($tab = 'dashboard') => view('admin.module-livewire', [
            'title' => 'Order Guard',
            'component' => 'admin.order-guard-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:order-guard.manage')->name('order-guard.index');

        // 04. Fraud Checker
        Route::get('/fraud-checker/{tab?}', fn ($tab = 'check') => view('admin.module-livewire', [
            'title' => 'Fraud Checker',
            'component' => 'admin.fraud-checker-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:fraud.check')->name('fraud-checker.index');

        // 05. Purchases & Suppliers
        Route::get('/purchases/{tab?}', fn ($tab = 'list') => view('admin.module-livewire', [
            'title' => 'Purchases & Suppliers',
            'component' => 'admin.purchases-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:purchases.manage')->name('purchases.index');

        // 06. Sales Booster
        Route::get('/sales-booster/{tab?}', fn ($tab = 'order-bump') => view('admin.module-livewire', [
            'title' => 'Sales Booster',
            'component' => 'admin.sales-booster-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:sales-booster.manage')->name('sales-booster.index');

        // 07. Courier Integrations
        Route::get('/couriers/{tab?}', fn ($tab = 'steadfast') => view('admin.module-livewire', [
            'title' => 'Courier Integrations',
            'component' => 'admin.courier-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:courier.manage')->name('couriers.index');

        // 08. Products & Stock
        Route::get('/products/{tab?}', fn ($tab = 'all') => view('admin.module-livewire', [
            'title' => 'Products & Stock',
            'component' => 'admin.products-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:products.view')->name('products.index');

        // 09. Users, Roles & Customers
        Route::get('/users/{tab?}', fn ($tab = 'users') => view('admin.module-livewire', [
            'title' => 'Users & Permissions',
            'component' => 'admin.users-rbac-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:users.manage')->name('users.index');

        // 10. Marketing
        Route::get('/marketing/{tab?}', fn ($tab = 'coupons') => view('admin.module-livewire', [
            'title' => 'Marketing',
            'component' => 'admin.marketing-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:marketing.manage')->name('marketing.index');

        // 11. Tracking & Pixels
        Route::get('/tracking/{tab?}', fn ($tab = 'facebook') => view('admin.module-livewire', [
            'title' => 'Tracking & Analytics',
            'component' => 'admin.settings-panel-manager',
            'params' => ['section' => 'tracking', 'initialTab' => $tab],
        ]))->middleware('permission:tracking.manage')->name('tracking.index');

        // 12. Reports & Accounts
        Route::get('/reports/{tab?}', fn ($tab = 'profit') => view('admin.module-livewire', [
            'title' => 'Reports & Accounts',
            'component' => 'admin.reports-accounts-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:reports.view')->name('reports.index');

        // 13. SMS & Email
        Route::get('/comms/{tab?}', fn ($tab = 'sms') => view('admin.module-livewire', [
            'title' => 'SMS & Email',
            'component' => 'admin.settings-panel-manager',
            'params' => ['section' => 'comms', 'initialTab' => $tab],
        ]))->middleware('permission:comms.manage')->name('comms.index');

        // 14. Store Setup & Live Homepage Sections
        Route::get('/homepage-sections', fn () => view('admin.module-livewire', [
            'title' => 'Homepage Sections',
            'component' => 'admin.homepage-sections-manager',
            'params' => [],
        ]))->middleware('permission:settings.manage')->name('homepage-sections.index');

        Route::get('/settings/{tab?}', fn ($tab = 'general') => view('admin.module-livewire', [
            'title' => 'Store Setup',
            'component' => 'admin.settings-panel-manager',
            'params' => ['section' => 'settings', 'initialTab' => $tab],
        ]))->middleware('permission:settings.manage')->name('settings.index');

        // 15. System Tools
        Route::get('/system/{tab?}', fn ($tab = 'backup') => view('admin.module-livewire', [
            'title' => 'System Tools',
            'component' => 'admin.system-tools-manager',
            'params' => ['initialTab' => $tab],
        ]))->middleware('permission:system.manage')->name('system.index');
    });
});
