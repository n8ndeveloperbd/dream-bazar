<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'orders' => Order::count(),
                'products' => Product::count(),
                'categories' => Category::count(),
                'admins' => User::where('is_admin', true)->count(),
            ],
            'recentLogs' => AuditLog::with('user:id,name,email')
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
