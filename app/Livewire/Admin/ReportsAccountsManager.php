<?php

namespace App\Livewire\Admin;

use App\Models\FinancialTransaction;
use App\Models\Order;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;

class ReportsAccountsManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'profit';

    public string $txType = 'expense';
    public string $txCategory = 'Marketing Ads';
    public float $txAmount = 0;
    public string $txNote = '';

    public function mount(string $initialTab = 'profit'): void
    {
        $this->tab = request()->query('tab', $initialTab);
    }

    public function addTransaction(): void
    {
        abort_unless(auth()->user()?->hasPermission('accounts.manage'), 403);
        $this->validate([
            'txType' => ['required', 'in:income,expense'],
            'txCategory' => ['required', 'string', 'max:100'],
            'txAmount' => ['required', 'numeric', 'min:1'],
        ]);

        FinancialTransaction::create([
            'type' => $this->txType,
            'category' => $this->txCategory,
            'amount' => $this->txAmount,
            'transaction_date' => now()->toDateString(),
            'note' => $this->txNote ?: null,
            'created_by' => auth()->id(),
        ]);

        $this->reset(['txAmount', 'txNote']);
        session()->flash('msg', 'Financial transaction recorded.');
    }

    public function deleteTransaction(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('accounts.manage'), 403);
        FinancialTransaction::whereKey($id)->delete();
    }

    public function render()
    {
        $deliveredRevenue = (float) Order::where('is_incomplete', false)->where('status', 'delivered')->sum('subtotal');
        $deliveredShipping = (float) Order::where('is_incomplete', false)->where('status', 'delivered')->sum('delivery_charge');
        $returnedCount = Order::where('status', 'returned')->count();
        $deliveredCount = Order::where('status', 'delivered')->count();
        $totalOrders = Order::where('is_incomplete', false)->count();
        $manualIncome = (float) FinancialTransaction::where('type', 'income')->sum('amount');
        $manualExpenses = (float) FinancialTransaction::where('type', 'expense')->sum('amount');
        $netProfit = ($deliveredRevenue + $manualIncome) - $manualExpenses;

        $staff = User::where('is_admin', true)->get()->map(fn (User $u) => [
            'name' => $u->name,
            'email' => $u->email,
            'assigned' => Order::where('assigned_to', $u->id)->count(),
            'delivered' => Order::where('assigned_to', $u->id)->where('status', 'delivered')->count(),
        ]);

        return view('livewire.admin.reports-accounts-manager', [
            'summary' => [
                'delivered_revenue' => $deliveredRevenue,
                'delivered_shipping' => $deliveredShipping,
                'manual_income' => $manualIncome,
                'manual_expenses' => $manualExpenses,
                'net_profit' => $netProfit,
                'total_orders' => $totalOrders,
                'delivered_count' => $deliveredCount,
                'returned_count' => $returnedCount,
                'rto_rate' => ($deliveredCount + $returnedCount) > 0 ? round(($returnedCount / ($deliveredCount + $returnedCount)) * 100, 1) : 0,
            ],
            'staff' => $staff,
            'returns' => Order::where('status', 'returned')->latest()->get(),
            'transactions' => FinancialTransaction::latest()->get(),
            'sources' => Order::where('is_incomplete', false)->selectRaw('order_source, COUNT(*) as cnt, SUM(total) as total_val')->groupBy('order_source')->get(),
        ]);
    }
}
