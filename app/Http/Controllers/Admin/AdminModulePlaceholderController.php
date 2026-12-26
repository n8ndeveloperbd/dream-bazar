<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminModulePlaceholderController extends Controller
{
    public function __invoke(Request $request, string $section): View
    {
        $catalog = [
            'orders' => ['title' => 'Orders Management', 'title_bn' => 'অর্ডার ম্যানেজমেন্ট', 'module' => 'Module 3'],
            'order-guard' => ['title' => 'Order Guard', 'title_bn' => 'অর্ডার গার্ড', 'module' => 'Module 6'],
            'fraud-checker' => ['title' => 'Fraud Checker', 'title_bn' => 'ফ্রড চেকার', 'module' => 'Module 6'],
            'purchases' => ['title' => 'Purchases & Suppliers', 'title_bn' => 'পারচেজ ও সাপ্লায়ার', 'module' => 'Module 7'],
            'sales-booster' => ['title' => 'Sales Booster', 'title_bn' => 'সেলস বুস্টার', 'module' => 'Module 8'],
            'couriers' => ['title' => 'Courier Integrations', 'title_bn' => 'কুরিয়ার ইন্টিগ্রেশন', 'module' => 'Module 9'],
            'products' => ['title' => 'Products & Inventory', 'title_bn' => 'পণ্য ও ইনভেন্টরি', 'module' => 'Module 4'],
            'users' => ['title' => 'Users & Permissions', 'title_bn' => 'ইউজার ও পারমিশন', 'module' => 'Module 5'],
            'marketing' => ['title' => 'Marketing', 'title_bn' => 'মার্কেটিং', 'module' => 'Module 10'],
            'tracking' => ['title' => 'Tracking & Analytics Integrations', 'title_bn' => 'ট্র্যাকিং ও অ্যানালিটিক্স', 'module' => 'Module 12'],
            'reports' => ['title' => 'Reports & Accounts', 'title_bn' => 'রিপোর্টস ও অ্যাকাউন্টস', 'module' => 'Module 11'],
            'comms' => ['title' => 'SMS & Email', 'title_bn' => 'এসএমএস ও ইমেইল', 'module' => 'Module 12'],
            'settings' => ['title' => 'Store Settings', 'title_bn' => 'স্টোর সেটিংস', 'module' => 'Module 13'],
            'system' => ['title' => 'System Tools', 'title_bn' => 'সিস্টেম টুলস', 'module' => 'Module 14'],
        ];

        abort_unless(isset($catalog[$section]), 404);

        return view('admin.module-placeholder', [
            'meta' => $catalog[$section],
            'tab' => $request->query('tab', 'overview'),
        ]);
    }
}
