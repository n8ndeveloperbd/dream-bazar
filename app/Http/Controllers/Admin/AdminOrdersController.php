<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class AdminOrdersController extends Controller
{
    public function index(string $tab = 'all'): View
    {
        return view('admin.orders.index', ['tab' => $tab]);
    }

    public function invoice(Order $order): View
    {
        return view('admin.orders.invoice', ['order' => $order]);
    }
}
